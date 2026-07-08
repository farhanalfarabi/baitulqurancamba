@extends('admin.layouts.app')

@section('title', 'Data Guru')
@section('breadcrumb', 'Daftar seluruh tenaga pendidik')

@section('content')

<div class="flex items-center justify-between mb-[20px]">
    <div class="flex gap-[10px] flex-wrap">
        @foreach(['Semua' => '', 'Agama' => 'agama', 'Umum' => 'umum'] as $label => $val)
        <a href="{{ $val ? '/admin/guru?jenis='.$val : '/admin/guru' }}"
           class="{{ (!request('jenis') && $label === 'Semua') || request('jenis') === $val ? 'bg-[#262626] text-white' : 'bg-white text-[#262626] hover:bg-[#f5f5f5]' }} border-2 border-[#262626] font-['Outfit'] font-medium text-[13px] px-[14px] py-[7px] rounded-[8px] transition-colors">
            {{ $label }}
        </a>
        @endforeach
    </div>
    <a href="/admin/guru/create"
       class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[8px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all flex items-center gap-[8px]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Guru
    </a>
</div>

<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-[#f5f5f5] border-b-2 border-[#262626]">
                    @foreach(['No', 'Nama', 'Bidang Mengajar', 'Jenis', 'No. HP', 'Status', 'Aksi'] as $h)
                    <th class="text-left px-[16px] py-[13px] font-['Outfit'] font-semibold text-[#262626] text-[12px] md:text-[13px] whitespace-nowrap">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @php
                    $guru = [
                        [1, 'Ust. Ahmad Hambali',    'Tahfizh Al-Qur\'an',    'Agama', '081234567801', 'Aktif'],
                        [2, 'Ust. Muhammad Ikhwan',  'Fiqih & Aqidah',        'Agama', '081234567802', 'Aktif'],
                        [3, 'Ustadzah Fatimah',      'Tahsin & Tajwid',       'Agama', '081234567803', 'Aktif'],
                        [4, 'Bpk. Rizal, S.Pd',      'Matematika',            'Umum',  '081234567804', 'Aktif'],
                        [5, 'Ibu Nurhayati, S.Pd',   'Bahasa Indonesia',      'Umum',  '081234567805', 'Aktif'],
                        [6, 'Bpk. Sulaiman, S.Pd',   'IPA',                   'Umum',  '081234567806', 'Aktif'],
                        [7, 'Ust. Abdullah Hasan',   'Bahasa Arab',           'Agama', '081234567807', 'Aktif'],
                        [8, 'Ibu Rahma, S.Pd',        'Bahasa Inggris',        'Umum',  '081234567808', 'Aktif'],
                    ];
                @endphp
                @foreach($guru as $i => $row)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-[#fafafa]' }} border-b border-[#eee] hover:bg-[#f0fff4] transition-colors">
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $row[0] }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-semibold text-[#262626] text-[13px] md:text-[14px] whitespace-nowrap">{{ $row[1] }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] whitespace-nowrap">{{ $row[2] }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="{{ $row[3] === 'Agama' ? 'bg-[#d4f5e2] text-[#1a7a45]' : 'bg-[#cce8ff] text-[#1a4a7a]' }} border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[8px] py-[2px] rounded-[4px]">{{ $row[3] }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $row[4] }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="bg-[#d4f5e2] text-[#1a7a45] border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[10px] py-[3px] rounded-[6px]">{{ $row[5] }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] flex gap-[8px]">
                        <button class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Edit</button>
                        <button class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-[20px] py-[14px] border-t-2 border-[#eee]">
        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">Total: 18 tenaga pendidik (10 Agama, 8 Umum)</p>
    </div>
</div>

@endsection
