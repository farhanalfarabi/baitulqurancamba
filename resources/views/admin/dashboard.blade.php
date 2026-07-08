@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Selamat datang kembali')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-[16px] md:gap-[20px] mb-[30px]">
    @foreach([
        ['label' => 'Total Pendaftar',   'value' => '48',  'sub' => '+5 minggu ini',  'bg' => 'bg-[#ff8d4d]',  'iconbg' => 'bg-[#fff]', 'textcolor' => 'text-white', 'subcolor' => 'text-orange-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />'],
        ['label' => 'Pending Review',    'value' => '12',  'sub' => 'Menunggu proses', 'bg' => 'bg-[#f59e0b]',  'iconbg' => 'bg-[#fff]', 'textcolor' => 'text-white', 'subcolor' => 'text-yellow-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />'],
        ['label' => 'Santri Aktif',      'value' => '124', 'sub' => 'SMP & SMA',       'bg' => 'bg-[#10b981]',  'iconbg' => 'bg-[#fff]', 'textcolor' => 'text-white', 'subcolor' => 'text-emerald-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />'],
        ['label' => 'Total Guru',        'value' => '18',  'sub' => 'Agama & Umum',    'bg' => 'bg-[#6366f1]',  'iconbg' => 'bg-[#fff]', 'textcolor' => 'text-white', 'subcolor' => 'text-indigo-100', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />'],
    ] as $stat)
    <div class="{{ $stat['bg'] }} border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px] md:p-[24px] flex flex-col gap-[16px]">
        <div class="{{ $stat['iconbg'] }} border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center opacity-90">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px] text-[#262626]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                {!! $stat['icon'] !!}
            </svg>
        </div>
        <div>
            <p class="font-['Raleway'] font-bold {{ $stat['textcolor'] }} text-[28px] md:text-[34px] leading-none">{{ $stat['value'] }}</p>
            <p class="font-['Outfit'] font-semibold {{ $stat['textcolor'] }} text-[13px] md:text-[15px] mt-[4px]">{{ $stat['label'] }}</p>
            <p class="font-['Outfit'] font-medium {{ $stat['subcolor'] }} text-[12px] mt-[2px]">{{ $stat['sub'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Recent Registrations --}}
<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden mb-[20px]">
    <div class="flex items-center justify-between px-[20px] md:px-[28px] py-[16px] border-b-2 border-[#262626] bg-[#f9f9f9]">
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[16px] md:text-[18px]">Pendaftar Terbaru</h2>
        <a href="/admin/pendaftaran" class="font-['Outfit'] font-medium text-[#ff8d4d] text-[13px] hover:underline">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-[#f5f5f5] border-b-2 border-[#262626]">
                    @foreach(['Nama', 'Asal Sekolah', 'Program', 'Tanggal', 'Status'] as $h)
                    <th class="text-left px-[16px] md:px-[20px] py-[12px] font-['Outfit'] font-semibold text-[#262626] text-[12px] md:text-[13px] whitespace-nowrap">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['Ahmad Fauzi',    'SMP Negeri 1 Camba',   'Tahfizh Intensif', '08 Jul 2026', 'Menunggu'],
                    ['Siti Aisyah',    'MTs Al-Hikmah',        'Tahfizh Regular',  '07 Jul 2026', 'Diterima'],
                    ['Muhammad Rizki', 'SD Negeri 2 Maros',    'Tahfizh Intensif', '06 Jul 2026', 'Menunggu'],
                    ['Nur Fadilah',    'MI Darul Ulum',        'Tahsin',           '05 Jul 2026', 'Ditolak'],
                    ['Habibi Rahman',  'SMP Islam Terpadu',    'Tahfizh Regular',  '04 Jul 2026', 'Menunggu'],
                ] as $i => $row)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-[#fafafa]' }} border-b border-[#eee] hover:bg-[#fff5f0] transition-colors">
                    <td class="px-[16px] md:px-[20px] py-[12px] font-['Outfit'] font-semibold text-[#262626] text-[13px] md:text-[14px]">{{ $row[0] }}</td>
                    <td class="px-[16px] md:px-[20px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] md:text-[14px] whitespace-nowrap">{{ $row[1] }}</td>
                    <td class="px-[16px] md:px-[20px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] md:text-[14px] whitespace-nowrap">{{ $row[2] }}</td>
                    <td class="px-[16px] md:px-[20px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px] whitespace-nowrap">{{ $row[3] }}</td>
                    <td class="px-[16px] md:px-[20px] py-[12px]">
                        @php
                            $colors = ['Menunggu' => 'bg-[#fff3cc] text-[#856404]', 'Diterima' => 'bg-[#d4f5e2] text-[#1a7a45]', 'Ditolak' => 'bg-[#ffe5e5] text-[#c53030]'];
                        @endphp
                        <span class="inline-block {{ $colors[$row[4]] }} border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[10px] py-[3px] rounded-[6px]">{{ $row[4] }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Quick Links --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-[16px]">
    @foreach([
        ['Tambah Santri', '/admin/santri/create', 'bg-[#d4f5e2]', '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />'],
        ['Tambah Guru',   '/admin/guru/create',   'bg-[#cce8ff]', '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />'],
        ['Kelola Website','/admin/website',        'bg-[#f4e8fd]', '<path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />'],
    ] as $link)
    <a href="{{ $link[1] }}" class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px] flex items-center gap-[14px] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
        <div class="{{ $link[2] }} border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px]" fill="none" viewBox="0 0 24 24" stroke="#262626" stroke-width="1.8">{!! $link[3] !!}</svg>
        </div>
        <span class="font-['Outfit'] font-semibold text-[#262626] text-[14px] md:text-[15px]">{{ $link[0] }}</span>
    </a>
    @endforeach
</div>

@endsection
