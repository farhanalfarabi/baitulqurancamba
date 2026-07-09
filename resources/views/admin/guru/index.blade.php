@extends('admin.layouts.app')

@section('title', 'Data Guru')
@section('breadcrumb', 'Daftar seluruh tenaga pendidik')

@section('content')

@if(session('success'))
<div class="bg-[#d4f5e2] border-2 border-[#262626] rounded-[10px] p-[14px_20px] mb-[20px] shadow-[3px_3px_0px_#262626]">
    <p class="font-['Outfit'] font-semibold text-[#1a7a45] text-[13px]">{{ session('success') }}</p>
</div>
@endif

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
                @forelse($guru as $item)
                <tr class="{{ $loop->even ? 'bg-[#fafafa]' : 'bg-white' }} border-b border-[#eee] hover:bg-[#f0fff4] transition-colors">
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $guru->firstItem() + $loop->index }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-semibold text-[#262626] text-[13px] md:text-[14px] whitespace-nowrap">{{ $item->nama_lengkap }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] whitespace-nowrap">{{ $item->bidang_mengajar }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="{{ $item->jenis_guru === 'Agama' ? 'bg-[#d4f5e2] text-[#1a7a45]' : 'bg-[#cce8ff] text-[#1a4a7a]' }} border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[8px] py-[2px] rounded-[4px]">{{ $item->jenis_guru }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $item->no_hp }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="{{ $item->status === 'Aktif' ? 'bg-[#d4f5e2] text-[#1a7a45]' : 'bg-[#f5f5f5] text-[#888]' }} border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[10px] py-[3px] rounded-[6px]">{{ $item->status }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] flex gap-[8px]">
                        <a href="{{ route('admin.guru.edit', $item) }}" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Edit</a>
                        <form method="POST" action="{{ route('admin.guru.destroy', $item) }}" x-data
                            @submit.prevent="if (await confirmDialog({ message: 'Yakin hapus data guru ini?', confirmText: 'Ya, Hapus' })) $el.submit()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-[16px] py-[40px] text-center">
                        <p class="font-['Outfit'] font-medium text-[#888] text-[14px]">Belum ada data guru</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($guru->hasPages())
    <div class="px-[20px] py-[14px] border-t-2 border-[#eee] flex items-center justify-between">
        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">
            Menampilkan {{ $guru->firstItem() }} - {{ $guru->lastItem() }} dari {{ $guru->total() }} tenaga pendidik
        </p>
        <div class="flex gap-[8px]">
            {{ $guru->links() }}
        </div>
    </div>
    @else
    <div class="px-[20px] py-[14px] border-t-2 border-[#eee]">
        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">Total: {{ $guru->total() }} tenaga pendidik</p>
    </div>
    @endif
</div>

@endsection
