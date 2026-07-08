@extends('admin.layouts.app')

@section('title', 'Manajemen Pendaftaran')
@section('breadcrumb', 'Daftar semua calon santri')

@section('content')

{{-- Filter & Search --}}
<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[16px] md:p-[20px] mb-[20px] flex flex-col sm:flex-row gap-[12px] items-start sm:items-center justify-between">
    <div class="flex gap-[10px] items-center flex-wrap">
        @foreach(['Semua' => '', 'Menunggu' => 'menunggu', 'Diterima' => 'diterima', 'Ditolak' => 'ditolak'] as $label => $val)
        <a href="{{ $val ? '/admin/pendaftaran?status='.$val : '/admin/pendaftaran' }}"
           class="{{ (!request('status') && $label === 'Semua') || request('status') === $val ? 'bg-[#262626] text-white' : 'bg-[#f5f5f5] text-[#262626] hover:bg-[#eee]' }} border-2 border-[#262626] font-['Outfit'] font-medium text-[13px] px-[14px] py-[7px] rounded-[8px] transition-colors">
            {{ $label }}
        </a>
        @endforeach
    </div>
    <div class="relative w-full sm:w-[240px]">
        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-[12px] top-1/2 -translate-y-1/2 w-[16px] h-[16px] text-[#888]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" placeholder="Cari nama pendaftar..."
               class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] pl-[36px] pr-[14px] py-[8px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors">
    </div>
</div>

{{-- Table --}}
<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-[#f5f5f5] border-b-2 border-[#262626]">
                    @foreach(['No', 'Nama', 'J/K', 'Asal Sekolah', 'Program', 'Tanggal Daftar', 'Status', 'Aksi'] as $h)
                    <th class="text-left px-[16px] py-[13px] font-['Outfit'] font-semibold text-[#262626] text-[12px] md:text-[13px] whitespace-nowrap">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $pendaftar = [
                        [1, 'Ahmad Fauzi',       'L', 'SMP Negeri 1 Camba',  'Tahfizh Intensif', '08 Jul 2026', 'Menunggu'],
                        [2, 'Siti Aisyah',       'P', 'MTs Al-Hikmah',       'Tahfizh Regular',  '07 Jul 2026', 'Diterima'],
                        [3, 'Muhammad Rizki',    'L', 'SD Negeri 2 Maros',   'Tahfizh Intensif', '06 Jul 2026', 'Menunggu'],
                        [4, 'Nur Fadilah',       'P', 'MI Darul Ulum',       'Tahsin',           '05 Jul 2026', 'Ditolak'],
                        [5, 'Habibi Rahman',     'L', 'SMP Islam Terpadu',   'Tahfizh Regular',  '04 Jul 2026', 'Menunggu'],
                        [6, 'Fatimah Azzahra',   'P', 'SDN 03 Bone',        'Tahfizh Intensif', '03 Jul 2026', 'Diterima'],
                        [7, 'Abdurrahman Wahid', 'L', 'MTs Nurul Islam',     'Tahfizh Regular',  '02 Jul 2026', 'Menunggu'],
                        [8, 'Khadijah Salmah',   'P', 'SD Al-Ikhlas',        'Tahsin',           '01 Jul 2026', 'Diterima'],
                    ];
                    $colors = ['Menunggu' => 'bg-[#fff3cc] text-[#856404]', 'Diterima' => 'bg-[#d4f5e2] text-[#1a7a45]', 'Ditolak' => 'bg-[#ffe5e5] text-[#c53030]'];
                @endphp
                @foreach($pendaftar as $i => $row)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-[#fafafa]' }} border-b border-[#eee] hover:bg-[#fff5f0] transition-colors">
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $row[0] }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-semibold text-[#262626] text-[13px] md:text-[14px] whitespace-nowrap">{{ $row[1] }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="{{ $row[2] === 'L' ? 'bg-[#cce8ff]' : 'bg-[#ffd5e8]' }} border border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[11px] px-[8px] py-[2px] rounded-[4px]">{{ $row[2] === 'L' ? 'Putra' : 'Putri' }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] whitespace-nowrap">{{ $row[3] }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] whitespace-nowrap">{{ $row[4] }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[12px] whitespace-nowrap">{{ $row[5] }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="inline-block {{ $colors[$row[6]] }} border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[10px] py-[3px] rounded-[6px]">{{ $row[6] }}</span>
                    </td>
                    <td class="px-[16px] py-[12px]">
                        <a href="/admin/pendaftaran/{{ $row[0] }}"
                           class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[12px] px-[12px] py-[6px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all whitespace-nowrap inline-block">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-[20px] py-[14px] border-t-2 border-[#eee] flex items-center justify-between">
        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">Menampilkan 8 dari 48 pendaftar</p>
        <div class="flex gap-[8px]">
            @foreach(['‹', '1', '2', '3', '›'] as $p)
            <button class="{{ $p === '1' ? 'bg-[#262626] text-white' : 'bg-white text-[#262626] hover:bg-[#f5f5f5]' }} border-2 border-[#262626] font-['Outfit'] font-medium text-[13px] w-[32px] h-[32px] rounded-[6px] transition-colors">{{ $p }}</button>
            @endforeach
        </div>
    </div>
</div>

@endsection
