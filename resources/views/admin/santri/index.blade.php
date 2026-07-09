@extends('admin.layouts.app')

@section('title', 'Data Santri')
@section('breadcrumb', 'Daftar seluruh santri aktif')

@section('content')

<div class="flex items-center justify-between mb-[20px]">
    <div class="flex gap-[10px] flex-wrap">
        @foreach(['Semua' => '', 'Aktif' => 'aktif', 'Alumni' => 'alumni'] as $label => $val)
        <a href="{{ $val ? '/admin/santri?status='.$val : '/admin/santri' }}"
           class="{{ (!request('status') && $label === 'Semua') || request('status') === $val ? 'bg-[#262626] text-white' : 'bg-white text-[#262626] hover:bg-[#f5f5f5]' }} border-2 border-[#262626] font-['Outfit'] font-medium text-[13px] px-[14px] py-[7px] rounded-[8px] transition-colors">
            {{ $label }}
        </a>
        @endforeach
    </div>
    <a href="{{ route('admin.santri.create') }}"
       class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[8px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all flex items-center gap-[8px]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Santri
    </a>
</div>

<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-[#f5f5f5] border-b-2 border-[#262626]">
                    @foreach(['No', 'Nama', 'Jenjang', 'Program', 'Tahun Masuk', 'Status', 'Aksi'] as $h)
                    <th class="text-left px-[16px] py-[13px] font-['Outfit'] font-semibold text-[#262626] text-[12px] md:text-[13px] whitespace-nowrap">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($santri as $i => $item)
                <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-[#fafafa]' }} border-b border-[#eee] hover:bg-[#f0fff4] transition-colors">
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $santri->firstItem() + $i }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-semibold text-[#262626] text-[13px] md:text-[14px]">{{ $item->nama_lengkap }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="{{ $item->jenjang === 'SMP' ? 'bg-[#cce8ff]' : 'bg-[#e8d5f5]' }} border border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[11px] px-[8px] py-[2px] rounded-[4px]">{{ $item->jenjang }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#555] text-[13px] whitespace-nowrap">{{ $item->program }}</td>
                    <td class="px-[16px] py-[12px] font-['Outfit'] font-medium text-[#888] text-[13px]">{{ $item->tahun_masuk }}</td>
                    <td class="px-[16px] py-[12px]">
                        <span class="{{ $item->status === 'aktif' ? 'bg-[#d4f5e2] text-[#1a7a45]' : 'bg-[#f5f5f5] text-[#888]' }} border border-[#262626] font-['Outfit'] font-semibold text-[11px] px-[10px] py-[3px] rounded-[6px]">{{ ucfirst($item->status) }}</span>
                    </td>
                    <td class="px-[16px] py-[12px] flex gap-[8px]">
                        <a href="{{ route('admin.santri.show', $item) }}" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Detail</a>
                        <a href="{{ route('admin.santri.edit', $item) }}" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Edit</a>
                        <form method="POST" action="{{ route('admin.santri.destroy', $item) }}" x-data
                            @submit.prevent="if (await confirmDialog({ message: 'Yakin hapus data santri ini?', confirmText: 'Ya, Hapus' })) $el.submit()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[12px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-[16px] py-[40px] text-center">
                        <p class="font-['Outfit'] font-medium text-[#888] text-[14px]">Belum ada data santri</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-[20px] py-[14px] border-t-2 border-[#eee] flex items-center justify-between">
        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">
            Total: {{ $santri->total() }} santri
        </p>
        @if($santri->hasPages())
        <div>{{ $santri->links() }}</div>
        @endif
    </div>
</div>

@endsection
