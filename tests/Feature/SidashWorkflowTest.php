<?php

namespace Tests\Feature;

use App\Mail\ComplaintAssignedMail;
use App\Mail\ComplaintCompletedMail;
use App\Mail\ComplaintProcessingMail;
use App\Models\Complaint;
use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SidashWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $petugas;

    protected User $warga;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Mail::fake();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin_test@sidash.desa.id'],
            [
                'name' => 'Admin Test Desa',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $this->petugas = User::firstOrCreate(
            ['email' => 'petugas_test@sidash.desa.id'],
            [
                'name' => 'Petugas Test Lapangan',
                'phone' => '081298765432',
                'role' => 'petugas',
                'assigned_rw' => 'RW 01 s.d RW 08',
                'password' => Hash::make('password'),
            ]
        );

        $this->warga = User::firstOrCreate(
            ['email' => 'warga_test@sidash.desa.id'],
            [
                'name' => 'Warga Test Desa',
                'phone' => '085678901234',
                'role' => 'warga',
                'password' => Hash::make('password'),
            ]
        );
    }

    public function test_guest_can_view_landing_page(): void
    {
        Schedule::firstOrCreate(
            ['rw' => '03'],
            [
                'area_name' => 'Dusun Krajan Tengah',
                'days' => 'Senin & Kamis',
                'time_slot' => '07:00 - 09:00',
                'waste_type' => 'Organik & Anorganik',
                'officer_name' => 'Petugas Lapangan RW 03',
                'status' => 'Aktif',
            ]
        );

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SIDASH');
        $response->assertSee('PEDURUNGAN');
        $response->assertSee('x-model="search"', false);
        $response->assertSee('x-show="isRowVisible(', false);
        $response->assertSee('dayFilter', false);
        $response->assertSee('alpinejs', false);
        $response->assertSee('sidashSchedulesData', false);
    }

    public function test_guest_can_view_login_page_with_password_toggle(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Portal');
        $response->assertSee('showPassword', false);
        $response->assertSee('passwordToggleIcon', false);
        $response->assertSee('togglePasswordVisibility', false);
    }

    public function test_warga_can_view_11_rw_schedules(): void
    {
        Schedule::firstOrCreate(
            ['rw' => '01'],
            [
                'area_name' => 'Dusun Krajan',
                'days' => 'Senin & Kamis',
                'time_slot' => '07:30 - 09:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga',
                'officer_name' => 'Armada 01',
                'status' => 'Aktif',
            ]
        );

        $response = $this->actingAs($this->warga)->get(route('warga.schedules.index'));
        $response->assertStatus(200);
        $response->assertSee('RW 01');
    }

    public function test_warga_can_submit_complaint_and_view_history(): void
    {
        $file = UploadedFile::fake()->image('bukti_sampah.jpg', 600, 400);

        $response = $this->actingAs($this->warga)->post(route('warga.complaints.store'), [
            'rw' => '03',
            'rt' => '02',
            'address_detail' => 'Jalan Melati No. 5 depan pos satpam',
            'description' => 'Sampah rumah tangga belum dijemput petugas sejak pagi hari dan menumpuk.',
            'photo_evidence' => $file,
        ]);

        $response->assertRedirect(route('warga.complaints.history'));
        $response->assertSessionHas('success', 'Berhasil! Laporan pengaduan sampah Anda berhasil dikirim dan tercatat di sistem warga. Menunggu verifikasi dari admin desa.');

        $this->assertEquals('Asia/Jakarta', config('app.timezone'));

        $this->assertDatabaseHas('complaints', [
            'user_id' => $this->warga->id,
            'rw' => '03',
            'rt' => '02',
            'status' => 'pending',
        ]);

        $complaint = Complaint::where('user_id', $this->warga->id)->latest()->first();
        $this->assertNotNull($complaint);
        $this->assertNotNull($complaint->created_at);
        Storage::disk('public')->assertExists($complaint->photo_evidence);

        // Riwayat status pending
        $historyResponse = $this->actingAs($this->warga)->get(route('warga.complaints.history'));
        $historyResponse->assertStatus(200);
        $historyResponse->assertSee($complaint->ticket_number);
        $historyResponse->assertSee('Menunggu Verifikasi (Pending)');
    }

    public function test_admin_can_view_complaints_and_process_assignment_with_notifications(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'LAP-TEST-001',
            'user_id' => $this->warga->id,
            'rw' => '05',
            'rt' => '01',
            'address_detail' => 'Jalan Anggrek No. 10',
            'description' => 'Tumpukan sampah plastik dan dedaunan belum diangkut.',
            'photo_evidence' => 'complaints/test.jpg',
            'status' => 'pending',
        ]);

        $dashboardResponse = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee($complaint->ticket_number);

        // Admin klik "Proses" dan menugaskan Petugas Lapangan
        $assignResponse = $this->actingAs($this->admin)->post(route('admin.complaints.assign', $complaint), [
            'officer_id' => $this->petugas->id,
            'admin_notes' => 'Segera angkut menggunakan Tossa 01.',
        ]);

        $assignResponse->assertRedirect();

        // Verifikasi database: status berubah jadi processing
        $complaint->refresh();
        $this->assertEquals('processing', $complaint->status);
        $this->assertEquals($this->petugas->id, $complaint->assigned_to);
        $this->assertNotNull($complaint->assigned_at);

        // Verifikasi Email notifikasi terkirim ke petugas dengan data RW dinamis
        Mail::assertSent(ComplaintAssignedMail::class, function ($mail) use ($complaint) {
            $hasRecipient = $mail->hasTo($this->petugas->email);
            $subjectHasRw = str_contains($mail->envelope()->subject, 'RW '.$complaint->rw);
            $content = $mail->render();
            $bodyHasRw = str_contains($content, 'RW '.$complaint->rw);
            $bodyHasNotice = str_contains($content, 'ada pengaduan sampah baru dari warga di');

            return $hasRecipient && $subjectHasRw && $bodyHasRw && $bodyHasNotice;
        });
    }

    public function test_petugas_can_view_processing_tasks_and_mark_completed_with_proof(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'LAP-TEST-002',
            'user_id' => $this->warga->id,
            'rw' => '02',
            'rt' => '04',
            'address_detail' => 'Jalan Kenanga No. 15',
            'description' => 'Tong sampah penuh dan tumpah ke jalanan.',
            'photo_evidence' => 'complaints/test.jpg',
            'status' => 'processing',
            'assigned_to' => $this->petugas->id,
            'assigned_at' => now(),
        ]);

        // Petugas buka dashboard
        $officerDashboard = $this->actingAs($this->petugas)->get(route('petugas.dashboard'));
        $officerDashboard->assertStatus(200);
        $officerDashboard->assertSee($complaint->ticket_number);

        // Petugas klik tombol "Selesai" dan upload foto bukti bersih
        $completionPhoto = UploadedFile::fake()->image('bukti_bersih.jpg', 600, 400);

        $completeResponse = $this->actingAs($this->petugas)->post(route('petugas.tasks.complete', $complaint), [
            'completion_photo' => $completionPhoto,
            'completion_notes' => 'Sampah telah diangkut bersih dengan Tossa, lokasi disapu rapi.',
        ]);

        $completeResponse->assertRedirect(route('petugas.dashboard', ['tab' => 'completed']));

        $complaint->refresh();
        $this->assertEquals('completed', $complaint->status);
        $this->assertNotNull($complaint->completion_photo);
        $this->assertNotNull($complaint->completed_at);
        Storage::disk('public')->assertExists($complaint->completion_photo);

        // Cek riwayat warga juga menampilkan status completed
        $wargaHistory = $this->actingAs($this->warga)->get(route('warga.complaints.history'));
        $wargaHistory->assertStatus(200);
        $wargaHistory->assertSee('Selesai Diangkut (Completed)');

        // Verifikasi email penyelesaian terkirim ke warga
        Mail::assertSent(ComplaintCompletedMail::class, function ($mail) {
            return $mail->hasTo($this->warga->email);
        });
    }

    public function test_petugas_can_start_task_and_trigger_processing_notification_to_warga(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'LAP-TEST-003',
            'user_id' => $this->warga->id,
            'rw' => '03',
            'rt' => '01',
            'address_detail' => 'Jalan Mawar No. 8',
            'description' => 'Sampah ranting dan dedaunan memenuhi selokan.',
            'photo_evidence' => 'complaints/test.jpg',
            'status' => 'processing',
            'assigned_to' => $this->petugas->id,
            'assigned_at' => now(),
        ]);

        // Petugas klik tombol "Mulai Tangani"
        $startResponse = $this->actingAs($this->petugas)->post(route('petugas.tasks.start', $complaint));
        $startResponse->assertRedirect();

        $complaint->refresh();
        $this->assertEquals('processing', $complaint->status);
        $this->assertNotNull($complaint->started_at);

        // Verifikasi email processing terkirim ke warga pelapor
        Mail::assertSent(ComplaintProcessingMail::class, function ($mail) {
            return $mail->hasTo($this->warga->email);
        });
    }

    public function test_warga_can_view_detail_and_submit_rating_and_feedback_on_completed_complaint(): void
    {
        $complaint = Complaint::create([
            'ticket_number' => 'LAP-TEST-004',
            'user_id' => $this->warga->id,
            'rw' => '04',
            'rt' => '02',
            'address_detail' => 'Jalan Melati No. 12',
            'description' => 'Sampah dapur belum diambil.',
            'photo_evidence' => 'complaints/test.jpg',
            'status' => 'completed',
            'assigned_to' => $this->petugas->id,
            'assigned_at' => now()->subHours(2),
            'started_at' => now()->subHour(),
            'completion_photo' => 'completions/test.jpg',
            'completion_notes' => 'Telah diangkut bersih.',
            'completed_at' => now(),
        ]);

        // Warga membuka detail laporan
        $detailResponse = $this->actingAs($this->warga)->get(route('warga.complaints.show', $complaint));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($complaint->ticket_number);
        $detailResponse->assertSee('Bagaimana Kinerja Petugas Pengangkut Sampah?');

        // Warga mengirimkan rating bintang 5 dan masukan
        $feedbackResponse = $this->actingAs($this->warga)->post(route('warga.complaints.feedback', $complaint), [
            'rating' => 5,
            'feedback_notes' => 'Petugas sangat cepat dan ramah, lokasi disapu bersih!',
        ]);

        $feedbackResponse->assertRedirect();

        // Verifikasi pada model complaint
        $complaint->refresh();
        $this->assertEquals(5, $complaint->rating);
        $this->assertEquals('Petugas sangat cepat dan ramah, lokasi disapu bersih!', $complaint->feedback_notes);
        $this->assertNotNull($complaint->feedback_submitted_at);

        // Verifikasi pada tabel feedback utama desa
        $this->assertDatabaseHas('feedback', [
            'complaint_id' => $complaint->id,
            'rating' => 5,
            'category' => 'Ulasan Pengaduan',
        ]);

        // Verifikasi Admin dapat melihat feedback ini di dashboard dan menu feedback
        $adminFeedbackResponse = $this->actingAs($this->admin)->get(route('admin.feedbacks.index'));
        $adminFeedbackResponse->assertStatus(200);
        $adminFeedbackResponse->assertSee('Ulasan Penanganan Sampah Tiket #'.$complaint->ticket_number);
    }

    public function test_warga_can_submit_feedback(): void
    {
        $response = $this->actingAs($this->warga)->post(route('warga.feedback.store'), [
            'name' => 'Warga Test',
            'email' => 'warga_test@sidash.desa.id',
            'phone' => '085678901234',
            'category' => 'Pelayanan Pengangkutan',
            'subject' => 'Saran penambahan armada di RW 03',
            'message' => 'Mohon armada diperbanyak agar pengangkutan tidak terlambat di sore hari.',
            'rating' => 5,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('feedback', [
            'email' => 'warga_test@sidash.desa.id',
            'rating' => 5,
        ]);
    }

    public function test_role_middleware_prevents_unauthorized_access(): void
    {
        // Warga mencoba akses dashboard Admin -> ditolak & diredirect ke layanannya
        $response = $this->actingAs($this->warga)->get(route('admin.dashboard'));
        $response->assertRedirect(route('warga.schedules.index'));

        // Petugas mencoba akses dashboard Admin -> ditolak & diredirect ke layanannya
        $petugasResponse = $this->actingAs($this->petugas)->get(route('admin.dashboard'));
        $petugasResponse->assertRedirect(route('petugas.dashboard'));
    }

    public function test_public_registration_creates_only_warga_role(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Warga Mandiri Baru',
            'email' => 'warga.baru@example.com',
            'phone' => '081299998888',
            'role' => 'petugas', // Percobaan manipulasi input role
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('warga.schedules.index'));

        // Pastikan akun tetap ber-role 'warga'
        $this->assertDatabaseHas('users', [
            'email' => 'warga.baru@example.com',
            'role' => 'warga',
        ]);
    }

    public function test_admin_can_register_new_petugas_lapangan(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.officers.store'), [
            'name' => 'Petugas Baru Armada Barat',
            'email' => 'petugas.baru@sidash.desa.id',
            'phone' => '081234567899',
            'assigned_rw' => 'RW 01 s.d RW 04',
            'schedule_days' => 'Senin & Kamis',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.officers.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'petugas.baru@sidash.desa.id',
            'role' => 'petugas',
            'assigned_rw' => 'RW 01 s.d RW 04',
            'schedule_days' => 'Senin & Kamis',
        ]);

        // Logout admin terlebih dahulu, lalu login menggunakan akun petugas baru yang dibuatkan admin
        auth()->logout();

        $loginResponse = $this->post(route('login.post'), [
            'email' => 'petugas.baru@sidash.desa.id',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('petugas.dashboard'));
    }

    public function test_admin_cannot_delete_petugas_with_active_processing_tasks(): void
    {
        $officer = User::create([
            'name' => 'Petugas Sibuk',
            'email' => 'petugas.sibuk@sidash.desa.id',
            'phone' => '081233334444',
            'role' => 'petugas',
            'password' => Hash::make('password'),
        ]);

        Complaint::create([
            'ticket_number' => 'LAP-ACTIVE-01',
            'user_id' => $this->warga->id,
            'rw' => '01',
            'rt' => '01',
            'address_detail' => 'Lokasi tugas',
            'description' => 'Sampah aktif',
            'photo_evidence' => 'complaints/test.jpg',
            'status' => 'processing',
            'assigned_to' => $officer->id,
            'assigned_at' => now(),
        ]);

        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.officers.destroy', $officer));
        $deleteResponse->assertSessionHas('error');

        // Petugas tidak boleh terhapus karena masih ada tugas aktif
        $this->assertDatabaseHas('users', [
            'id' => $officer->id,
        ]);
    }

    public function test_three_official_officers_can_login_with_aligned_schedules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $officers = [
            [
                'email' => 'wahyukejang70@gmail.com',
                'password' => 'petugaslapangan@1',
                'name' => 'Wahyu Hidayat',
                'schedule_days' => 'Senin & Kamis',
            ],
            [
                'email' => 'petugas2@sidash.com',
                'password' => 'petugaslapangan@2',
                'name' => 'Ipul',
                'schedule_days' => 'Selasa & Jumat',
            ],
            [
                'email' => 'petugas3@sidash.com',
                'password' => 'petugaslapangan@3',
                'name' => 'Gunawan',
                'schedule_days' => 'Rabu & Sabtu',
            ],
        ];

        foreach ($officers as $data) {
            $this->assertDatabaseHas('users', [
                'email' => $data['email'],
                'name' => $data['name'],
                'role' => 'petugas',
                'schedule_days' => $data['schedule_days'],
            ]);

            $loginResponse = $this->post(route('login.post'), [
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $loginResponse->assertRedirect(route('petugas.dashboard'));

            $dashResponse = $this->get(route('petugas.dashboard'));
            $dashResponse->assertStatus(200);
            $dashResponse->assertSee($data['name']);
            $dashResponse->assertSee($data['schedule_days']);

            auth()->logout();
        }
    }
}
