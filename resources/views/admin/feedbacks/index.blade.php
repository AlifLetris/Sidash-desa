@extends('layouts.app')

@section('title', 'Kritik dan Saran Warga Masuk')
@section('page_title', 'Kritik & Saran Warga')
@section('page_subtitle', 'Tinjauan masukan, evaluasi, dan rating kepuasan pelayanan kebersihan desa')

@section('content')
<div class="space-y-6">

    <!-- Stat Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <span class="text-xs font-semibold text-zinc-500">Total Masukan Warga</span>
            <p class="text-2xl font-black text-black mt-1">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Kritik dan saran tercatat</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <span class="text-xs font-semibold text-zinc-500">Rata-rata Penilaian Kepuasan</span>
            <div class="flex items-center gap-2 mt-1">
                <p class="text-2xl font-black text-black">{{ $stats['avg_rating'] }} / 5.0</p>
                <div class="text-amber-500 text-sm">
                    <i class="fa-solid fa-star"></i>
                </div>
            </div>
            <p class="text-[11px] text-zinc-400 mt-0.5">Skala penilaian bintang warga</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <span class="text-xs font-semibold text-zinc-500">Penilaian Bintang 5</span>
            <p class="text-2xl font-black text-black mt-1">{{ $stats['five_star'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Apresiasi sangat puas</p>
        </div>
    </div>

    <!-- Feedbacks List -->
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-zinc-200 flex items-center justify-between">
            <h3 class="font-bold text-sm text-black">Daftar Kritik & Saran dari Masyarakat</h3>
            <span class="text-xs text-zinc-500">Total: {{ $feedbacks->total() }} Pesan</span>
        </div>

        <div class="divide-y divide-zinc-100">
            @forelse($feedbacks as $fb)
                <div class="p-5 sm:p-6 hover:bg-zinc-50/60 transition-colors">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-zinc-100 text-black font-bold flex items-center justify-center text-sm border border-zinc-200">
                                {{ strtoupper(substr($fb->name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-black text-sm">{{ $fb->name }}</h4>
                                <div class="flex items-center gap-2 text-xs text-zinc-400 mt-0.5">
                                    <span><i class="fa-regular fa-envelope mr-1 text-zinc-400"></i>{{ $fb->email }}</span>
                                    @if($fb->phone)
                                        <span>•</span>
                                        <span><i class="fa-brands fa-whatsapp text-black mr-1"></i>{{ $fb->phone }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- Rating Stars -->
                            <div class="flex text-amber-500 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $fb->rating ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-zinc-100 text-zinc-800 border border-zinc-200">
                                {{ $fb->category }}
                            </span>
                            <span class="text-[11px] text-zinc-400">
                                {{ $fb->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-3 pl-13">
                        <p class="font-bold text-xs text-zinc-900">{{ $fb->subject }}</p>
                        <p class="text-xs text-zinc-700 mt-1 leading-relaxed bg-zinc-50 p-3 rounded-xl border border-zinc-200">
                            {{ $fb->message }}
                        </p>
                        @if($fb->complaint_id)
                            <div class="mt-2">
                                <a href="{{ route('admin.complaints.show', $fb->complaint_id) }}" 
                                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-black text-white hover:bg-zinc-800 text-[11px] font-bold transition-all shadow-2xs">
                                    <i class="fa-solid fa-file-lines text-[10px]"></i>
                                    <span>Tinjau Laporan Terkait (#{{ $fb->complaint?->ticket_number }})</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-zinc-400">
                    <i class="fa-regular fa-comments text-3xl mb-2 block text-zinc-300"></i>
                    Belum ada kritik dan saran yang masuk.
                </div>
            @endforelse
        </div>

        <div class="p-4 border-t border-zinc-200">
            {{ $feedbacks->links() }}
        </div>

    </div>

</div>
@endsection
