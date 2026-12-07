@extends('layouts.app')

@section('title', 'Master Jadwal Pengangkutan Sampah 16 RW')
@section('page_title', 'Master Jadwal Wilayah (16 RW)')
@section('page_subtitle', 'Pengaturan dan pemantauan jadwal operasional armada kebersihan di 16 Rukun Warga')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-zinc-200 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-sm text-black">Jadwal Rutin Pengangkutan Sampah Desa (16 RW)</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Seluruh 16 RW memiliki jadwal operasional teratur untuk efisiensi armada kebersihan</p>
            </div>
            <span class="text-xs font-bold text-black bg-zinc-100 border border-zinc-300 px-3 py-1 rounded-lg">
                16 Wilayah RW Terdaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-600">
                <thead class="bg-zinc-50 text-[11px] font-bold uppercase text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="py-3 px-4">RW</th>
                        <th class="py-3 px-4">Nama Dusun / Wilayah</th>
                        <th class="py-3 px-4">Hari Operasional</th>
                        <th class="py-3 px-4">Jam Pelayanan</th>
                        <th class="py-3 px-4">Kategori Sampah</th>
                        <th class="py-3 px-4">Armada & Petugas</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach($schedules as $s)
                        <tr class="hover:bg-zinc-50 transition-colors">
                            <td class="py-3 px-4 font-bold text-black">
                                <span class="w-8 h-8 rounded-lg bg-black text-white font-bold inline-flex items-center justify-center text-xs">
                                    {{ $s->rw }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-semibold text-zinc-900">
                                {{ $s->area_name }}
                            </td>
                            <td class="py-3 px-4 font-bold text-black">
                                <i class="fa-regular fa-calendar-check mr-1 text-black"></i>
                                {{ $s->days }}
                            </td>
                            <td class="py-3 px-4 font-medium text-zinc-700">
                                <i class="fa-regular fa-clock mr-1 text-zinc-400"></i>
                                {{ $s->time_slot }}
                            </td>
                            <td class="py-3 px-4 text-zinc-600">
                                {{ $s->waste_type }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-zinc-900">
                                <i class="fa-solid fa-truck-pickup mr-1 text-zinc-700"></i>
                                {{ $s->officer_name }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-zinc-100 text-zinc-900 border border-zinc-300">
                                    {{ $s->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
