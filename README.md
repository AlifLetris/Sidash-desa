# SIDASH (Sistem Informasi Pengelolaan Sampah Desa Pedurungan)

SIDASH adalah platform web layanan publik terpadu yang dirancang khusus untuk mengoptimalkan operasional kebersihan, pengelolaan jadwal pengangkutan sampah di 16 RW, serta memfasilitasi pelaporan pengaduan warga Desa Pedurungan secara *real-time*.

## 🚀 Fitur & Layanan Utama
* **Portal Warga:** Memungkinkan warga mendaftar akun, mengirim laporan pengaduan sampah lengkap dengan bukti foto, dan memantau status penanganan laporan secara *real-time* menggunakan nomor tiket unik (contoh: `#LAP-...`).
* **Dashboard Admin Desa:** Pusat kendali bagi admin untuk memverifikasi laporan masuk, mengatur jadwal pengangkutan, serta menugaskan aduan kepada petugas lapangan yang berwenang.
* **Portal Petugas Lapangan:** Membantu petugas (Wilayah Barat & Timur) menerima notifikasi penugasan sesuai wilayah RW, mengubah status penanganan (*Processing* hingga *Completed*), dan mengunggah foto bukti kebersihan.
* **Sistem Notifikasi & Ulasan:** Dilengkapi alur notifikasi otomatis (Email/WhatsApp) pada setiap perubahan status aduan, serta fitur penilaian bintang (*rating*), kritik, dan saran dari warga.

## 💻 Tech Stack (Teknologi yang Digunakan)
* **Backend Framework:** Laravel (PHP)
* **Database:** MySQL
* **Frontend & Styling:** Tailwind CSS, Blade Templates, JavaScript
* **Tools & Environment:** XAMPP, Git & GitHub, Laragon

## 👥 Hak Akses Login (Multi-Role)
Sistem ini dirancang dengan hak akses peran pengguna yang terpisah:
1. **Admin Desa:** Mengelola verifikasi data dan pembagian tugas petugas.
2. **Petugas Lapangan:** Menangani dan melaporkan progres pembersihan sampah di wilayah RW.
3. **Warga:** Mengajukan pengaduan, melihat status tiket, dan memberikan ulasan layanan.

---
*Dikembangkan sebagai wujud kontribusi teknologi untuk optimalisasi kebersihan lingkungan Desa Pedurungan.*