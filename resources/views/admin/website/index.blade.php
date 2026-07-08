@extends('admin.layouts.app')

@section('title', 'Kelola Website')
@section('breadcrumb', 'Manajemen konten website')

@section('content')

@if(session('success'))
<div class="bg-[#d4f5e2] border-2 border-[#262626] rounded-[10px] p-[14px_20px] mb-[20px] shadow-[3px_3px_0px_#262626]">
    <p class="font-['Outfit'] font-semibold text-[#1a7a45] text-[13px]">{{ session('success') }}</p>
</div>
@endif

<div x-data="{ tab: 'pengumuman' }">

    {{-- Tabs --}}
    <div class="flex gap-[0px] mb-[20px] bg-white border-2 border-[#262626] rounded-[12px] overflow-hidden shadow-[4px_4px_0px_#262626] w-fit">
        @foreach(['pengumuman' => 'Pengumuman', 'galeri' => 'Galeri', 'testimonial' => 'Testimonial', 'kontak' => 'Info Kontak'] as $key => $label)
        <button @click="tab = '{{ $key }}'"
                :class="tab === '{{ $key }}' ? 'bg-[#262626] text-white' : 'bg-white text-[#262626] hover:bg-[#f5f5f5]'"
                class="font-['Outfit'] font-semibold text-[13px] px-[18px] py-[10px] transition-colors border-r-2 border-[#262626] last:border-r-0">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- Pengumuman Tab --}}
    <div x-show="tab === 'pengumuman'">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-[20px]">
            {{-- List --}}
            <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
                <div class="bg-[#f9f9f9] border-b-2 border-[#262626] px-[20px] py-[14px]">
                    <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px]">Pengumuman Aktif</h2>
                </div>
                <div class="flex flex-col divide-y-2 divide-[#eee]">
                    @forelse($pengumuman as $item)
                    <div class="flex items-center justify-between px-[20px] py-[14px] gap-[12px]">
                        <div class="min-w-0">
                            <p class="font-['Outfit'] font-semibold text-[#262626] text-[13px] truncate">{{ $item->isi }}</p>
                            <p class="font-['Outfit'] font-medium text-[#888] text-[12px] mt-[2px]">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }} • {{ $item->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex gap-[8px] shrink-0">
                            <form method="POST" action="{{ route('admin.pengumuman.toggle', $item) }}">
                                @csrf
                                <button type="submit" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[11px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all whitespace-nowrap">
                                    {{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" onsubmit="return confirm('Yakin hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[11px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Hapus</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="px-[20px] py-[24px] text-center">
                        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">Belum ada pengumuman</p>
                    </div>
                    @endforelse
                </div>
            </div>
            {{-- Form --}}
            <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[16px]">Tambah Pengumuman</h2>
                <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="flex flex-col gap-[14px]">
                    @csrf
                    <div class="flex flex-col gap-[6px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Isi Pengumuman</label>
                        <textarea name="isi" rows="4" placeholder="Tulis isi pengumuman..."
                            class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors resize-none">{{ old('isi') }}</textarea>
                        @error('isi')
                        <p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center gap-[8px]">
                        <input type="checkbox" name="aktif" id="aktif" value="1" checked class="w-[16px] h-[16px] accent-[#1a5c2e]">
                        <label for="aktif" class="font-['Outfit'] font-medium text-[#262626] text-[13px]">Tampilkan di website</label>
                    </div>
                    <button type="submit" class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[20px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                        Simpan Pengumuman
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Galeri Tab --}}
    <div x-show="tab === 'galeri'" style="display:none">
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px] mb-[20px]">
            <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[14px]">Upload Foto Baru</h2>
            <div class="flex flex-col sm:flex-row gap-[12px]">
                <label for="upload-galeri" class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[16px] flex items-center gap-[10px] cursor-pointer hover:border-[#1a5c2e] hover:bg-[#f0fff4] transition-colors flex-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px] text-[#aaa]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span class="font-['Outfit'] font-medium text-[#888] text-[13px]">Pilih foto untuk diupload</span>
                    <input id="upload-galeri" type="file" accept=".jpg,.jpeg,.png" class="hidden" multiple>
                </label>
                <input type="text" placeholder="Keterangan foto..." class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors flex-1">
                <button class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[20px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all whitespace-nowrap">Upload</button>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-[12px]">
            @foreach(['Suasana Kelas', 'Halaqah Tahfizh', 'Kegiatan Ekstrakurikuler', 'Upacara', 'Lomba MTQ', 'Wisuda Santri'] as $foto)
            <div class="bg-white border-2 border-[#262626] rounded-[10px] shadow-[3px_3px_0px_#262626] overflow-hidden">
                <div class="bg-[#f5f5f5] h-[120px] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#ccc]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="px-[12px] py-[10px] flex items-center justify-between">
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[12px] truncate">{{ $foto }}</p>
                    <button class="text-[#c53030] hover:text-red-800 ml-[8px] shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Testimonial Tab --}}
    <div x-show="tab === 'testimonial'" style="display:none">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-[20px]">
            <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
                <div class="bg-[#f9f9f9] border-b-2 border-[#262626] px-[20px] py-[14px]">
                    <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px]">Testimoni</h2>
                </div>
                <div class="flex flex-col divide-y-2 divide-[#eee]">
                    @foreach(['Bpk. Ahmad — Wali Santri', 'Ibu Sari — Wali Santri', 'Ust. Hamid — Alumni'] as $item)
                    <div class="flex items-center justify-between px-[20px] py-[14px]">
                        <div>
                            <p class="font-['Outfit'] font-semibold text-[#262626] text-[13px]">{{ $item }}</p>
                            <p class="font-['Outfit'] font-medium text-[#888] text-[12px] mt-[2px]">Aktif • Bintang 5</p>
                        </div>
                        <button class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[11px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Hapus</button>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[16px]">Tambah Testimoni</h2>
                <form class="flex flex-col gap-[14px]">
                    <div class="grid grid-cols-2 gap-[12px]">
                        <div class="flex flex-col gap-[6px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Nama</label>
                            <input type="text" placeholder="Nama pemberi testimoni"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                        </div>
                        <div class="flex flex-col gap-[6px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Peran</label>
                            <input type="text" placeholder="Wali Santri / Alumni"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                        </div>
                    </div>
                    <div class="flex flex-col gap-[6px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Isi Testimoni</label>
                        <textarea rows="3" placeholder="Isi testimoni..." class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors resize-none"></textarea>
                    </div>
                    <button type="submit" class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[20px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                        Simpan Testimoni
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Info Kontak Tab --}}
    <div x-show="tab === 'kontak'" style="display:none">
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[24px] max-w-[600px]">
            <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[20px]">Informasi Kontak Website</h2>
            <form class="flex flex-col gap-[16px]">
                @foreach([
                    ['No. HP / WhatsApp', 'tel', '082124880061'],
                    ['Alamat Email', 'email', 'ponpestahfizhbaitulqurancamba@gmail.com'],
                    ['Alamat Pesantren', 'text', 'Jl. Poros Camba, Kab. Maros, Sulawesi Selatan'],
                ] as [$label, $type, $val])
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">{{ $label }}</label>
                    <input type="{{ $type }}" value="{{ $val }}"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                </div>
                @endforeach
                <div class="pt-[4px]">
                    <button type="submit" class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
