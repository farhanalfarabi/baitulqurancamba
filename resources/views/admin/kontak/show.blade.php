@extends('admin.layouts.app')

@section('title', 'Detail Pesan Kontak')
@section('breadcrumb', 'Informasi lengkap pesan masuk')

@section('content')

{{-- Back Button --}}
<a href="/admin/kontak" class="inline-flex items-center gap-[6px] bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] px-[14px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all mb-[20px]">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    Kembali
</a>

@if(session('success'))
<div class="bg-[#d4f5e2] border-2 border-[#262626] rounded-[10px] p-[14px_20px] mb-[20px] shadow-[3px_3px_0px_#262626]">
    <p class="font-['Outfit'] font-semibold text-[#1a7a45] text-[13px]">{{ session('success') }}</p>
</div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-3 gap-[20px]">

    {{-- Main Content --}}
    <div class="xl:col-span-2 flex flex-col gap-[20px]">

        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#ffdecc] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#ff8d4d] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">1</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Informasi Pengirim</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Orang Tua / Wali</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $kontak->nama_wali }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. Telepon / WhatsApp</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $kontak->no_telepon }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Program yang Diminati</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ ucfirst($kontak->program_diminati) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#cce8ff] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#4da6ff] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">2</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Pesan / Pertanyaan</h2>
            </div>
            <div class="p-[24px]">
                <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6] whitespace-pre-line">{{ $kontak->pesan }}</p>
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="flex flex-col gap-[20px]">

        {{-- Status Card --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[10px]">Status Pesan</p>
            <span class="inline-block {{ $kontak->getStatusBadgeClass() }} border-2 border-[#262626] font-['Outfit'] font-bold text-[13px] px-[14px] py-[6px] rounded-[8px] mb-[16px]">
                {{ ucfirst($kontak->status) }}
            </span>
            <div class="flex flex-col gap-[8px] pt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Tanggal Masuk</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">{{ $kontak->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] mb-[12px]">Aksi</p>
            <div class="flex flex-col gap-[10px]">
                @if($kontak->status !== 'ditindaklanjuti')
                    <form method="POST" action="{{ route('admin.kontak.ditindaklanjuti', $kontak) }}">
                        @csrf
                        <button type="submit" class="bg-[#1a7a45] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                            ✓ Tandai Ditindaklanjuti
                        </button>
                    </form>
                @endif

                @if($kontak->status !== 'baru')
                    <form method="POST" action="{{ route('admin.kontak.baru', $kontak) }}">
                        @csrf
                        <button type="submit" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                            ← Kembalikan ke Baru
                        </button>
                    </form>
                @endif

                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $kontak->no_telepon)) }}" target="_blank"
                   class="bg-[#4da6ff] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full block text-center">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>

    </div>

</div>

@endsection
