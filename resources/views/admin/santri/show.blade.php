@extends('admin.layouts.app')

@section('title', 'Detail Santri')
@section('breadcrumb', 'Informasi lengkap data santri')

@section('content')

{{-- Back Button --}}
<a href="{{ route('admin.santri.index') }}" class="inline-flex items-center gap-[6px] bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] px-[14px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all mb-[20px]">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    Kembali
</a>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-[20px]">

    {{-- Main Content --}}
    <div class="xl:col-span-2 flex flex-col gap-[20px]">

        {{-- Data Santri --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#ffdecc] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#ff8d4d] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">1</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Data Santri</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Lengkap</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->nama_lengkap }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Jenis Kelamin</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->jenis_kelamin }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Tempat Lahir</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->tempat_lahir }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Tanggal Lahir</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->tanggal_lahir->translatedFormat('d F Y') }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Alamat Lengkap</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->alamat }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. HP Santri</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->hp_santri ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Data Akademik --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#cce8ff] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#4da6ff] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">2</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Data Akademik</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Jenjang</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->jenjang }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Program</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->program }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Tahun Masuk</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->tahun_masuk }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Status</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ ucfirst($santri->status) }}</p>
                </div>
            </div>
        </div>

        {{-- Data Orang Tua --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#e8d5f5] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#a366d9] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">3</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Data Orang Tua</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Ayah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->nama_ayah ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. HP Ayah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->hp_ayah ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Ibu</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->nama_ibu ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. HP Ibu</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $santri->hp_ibu ?? '-' }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="flex flex-col gap-[20px]">

        {{-- Photo + Status Card --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <div class="bg-[#f5f5f5] border-2 border-[#262626] rounded-[10px] overflow-hidden w-full h-[220px] mb-[16px]">
                @if($santri->foto_santri)
                <img src="{{ asset('storage/'.$santri->foto_santri) }}" alt="Foto {{ $santri->nama_lengkap }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[48px] h-[48px] text-[#ccc]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                @endif
            </div>
            <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[10px]">Status</p>
            <span class="inline-block {{ $santri->status === 'aktif' ? 'bg-[#d4f5e2] text-[#1a7a45]' : 'bg-[#f5f5f5] text-[#888]' }} border-2 border-[#262626] font-['Outfit'] font-bold text-[13px] px-[14px] py-[6px] rounded-[8px] mb-[16px]">
                {{ ucfirst($santri->status) }}
            </span>
            <div class="flex flex-col gap-[8px] pt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Tanggal Ditambahkan</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">{{ $santri->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>
            @if($santri->pendaftaran)
            <div class="flex flex-col gap-[8px] pt-[12px] mt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Asal Pendaftaran</p>
                <a href="{{ route('admin.pendaftaran.show', $santri->pendaftaran) }}" class="font-['Outfit'] font-semibold text-primary text-[14px] hover:underline">
                    {{ $santri->pendaftaran->no_pendaftaran }}
                </a>
            </div>
            @endif
        </div>

        {{-- Actions --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] mb-[12px]">Aksi</p>
            <div class="flex flex-col gap-[10px]">
                <a href="{{ route('admin.santri.edit', $santri) }}" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full block text-center">
                    Edit Data Santri
                </a>
                <form method="POST" action="{{ route('admin.santri.destroy', $santri) }}" x-data
                    @submit.prevent="if (await confirmDialog({ message: 'Yakin hapus data santri ini?', confirmText: 'Ya, Hapus' })) $el.submit()">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                        Hapus Data Santri
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>

@endsection
