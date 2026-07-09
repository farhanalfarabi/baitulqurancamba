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
        @foreach(['pengumuman' => 'Pengumuman', 'galeri' => 'Galeri', 'testimonial' => 'Testimonial'] as $key => $label)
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
                            <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" x-data
                                @submit.prevent="if (await confirmDialog({ message: 'Yakin hapus pengumuman ini?', confirmText: 'Ya, Hapus' })) $el.submit()">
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
            <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data"
                x-data="{ files: [] }" @submit="if(!files.length) $event.preventDefault()">
                @csrf
                <div class="flex flex-col sm:flex-row gap-[12px]">
                    <label for="upload-galeri" class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[16px] flex items-center gap-[10px] cursor-pointer hover:border-[#1a5c2e] hover:bg-[#f0fff4] transition-colors flex-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px] text-[#aaa]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        <span class="font-['Outfit'] font-medium text-[#888] text-[13px]" x-text="files.length ? files.length + ' foto dipilih' : 'Pilih foto untuk diupload'"></span>
                        <input id="upload-galeri" name="foto[]" type="file" accept=".jpg,.jpeg,.png" class="hidden" multiple
                            @change="files = Array.from($event.target.files)">
                    </label>
                    <button type="submit" class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[20px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all whitespace-nowrap">Upload</button>
                </div>
                @error('foto')
                <p class="font-['Outfit'] font-medium text-red-600 text-[12px] mt-[8px]">{{ $message }}</p>
                @enderror
                @error('foto.*')
                <p class="font-['Outfit'] font-medium text-red-600 text-[12px] mt-[8px]">{{ $message }}</p>
                @enderror
            </form>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-[12px]">
            @forelse($galeri as $item)
            <div class="bg-white border-2 border-[#262626] rounded-[10px] shadow-[3px_3px_0px_#262626] overflow-hidden">
                <div class="bg-[#f5f5f5] h-[120px]">
                    <img src="{{ asset('storage/'.$item->foto) }}" alt="Foto galeri {{ $item->created_at->format('d M Y') }}" class="w-full h-full object-cover">
                </div>
                <div class="px-[12px] py-[10px] flex items-center justify-between">
                    <p class="font-['Outfit'] font-medium text-[#888] text-[11px]">{{ $item->created_at->format('d M Y') }}</p>
                    <form method="POST" action="{{ route('admin.galeri.destroy', $item) }}" x-data
                        @submit.prevent="if (await confirmDialog({ message: 'Yakin hapus foto ini?', confirmText: 'Ya, Hapus' })) $el.submit()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus foto" class="text-[#c53030] hover:text-red-800 ml-[8px] shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full px-[20px] py-[24px] text-center">
                <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">Belum ada foto galeri</p>
            </div>
            @endforelse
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
                    @forelse($testimoni as $item)
                    <div class="flex items-center justify-between px-[20px] py-[14px] gap-[12px]">
                        <div class="flex items-center gap-[12px] min-w-0">
                            <img src="{{ asset($item->avatar) }}" alt="Foto {{ $item->jenis_kelamin === 'Perempuan' ? 'akhwat' : 'ikhwan' }}" class="w-[36px] h-[36px] rounded-full border-2 border-[#262626] object-cover shrink-0">
                            <div class="min-w-0">
                                <p class="font-['Outfit'] font-semibold text-[#262626] text-[13px] truncate">{{ $item->nama }} — {{ $item->peran }}</p>
                                <p class="font-['Outfit'] font-medium text-[#888] text-[12px] mt-[2px]">{{ $item->aktif ? 'Aktif' : 'Nonaktif' }} • {{ $item->jenis_kelamin }}</p>
                            </div>
                        </div>
                        <div class="flex gap-[8px] shrink-0">
                            <form method="POST" action="{{ route('admin.testimoni.toggle', $item) }}">
                                @csrf
                                <button type="submit" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[11px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all whitespace-nowrap">
                                    {{ $item->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.testimoni.destroy', $item) }}" x-data
                                @submit.prevent="if (await confirmDialog({ message: 'Yakin hapus testimoni ini?', confirmText: 'Ya, Hapus' })) $el.submit()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-[#ffe5e5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#c53030] text-[11px] px-[10px] py-[5px] rounded-[6px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all">Hapus</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="px-[20px] py-[24px] text-center">
                        <p class="font-['Outfit'] font-medium text-[#888] text-[13px]">Belum ada testimoni</p>
                    </div>
                    @endforelse
                </div>
            </div>
            <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[16px]">Tambah Testimoni</h2>
                <form method="POST" action="{{ route('admin.testimoni.store') }}" class="flex flex-col gap-[14px]">
                    @csrf
                    <div class="grid grid-cols-2 gap-[12px]">
                        <div class="flex flex-col gap-[6px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Nama</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama pemberi testimoni"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                            @error('nama')
                            <p class="font-['Outfit'] font-medium text-red-600 text-[11px]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-[6px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Peran</label>
                            <input type="text" name="peran" value="{{ old('peran') }}" placeholder="Wali Santri / Alumni"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                            @error('peran')
                            <p class="font-['Outfit'] font-medium text-red-600 text-[11px]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex flex-col gap-[6px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Jenis Kelamin</label>
                        <div class="flex gap-[20px]">
                            <label class="flex items-center gap-[8px] cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin', 'Laki-laki') === 'Laki-laki' ? 'checked' : '' }} class="w-[16px] h-[16px] accent-[#1a5c2e] cursor-pointer">
                                <span class="font-['Outfit'] font-medium text-[#262626] text-[13px]">Laki-laki</span>
                            </label>
                            <label class="flex items-center gap-[8px] cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'checked' : '' }} class="w-[16px] h-[16px] accent-[#1a5c2e] cursor-pointer">
                                <span class="font-['Outfit'] font-medium text-[#262626] text-[13px]">Perempuan</span>
                            </label>
                        </div>
                        @error('jenis_kelamin')
                        <p class="font-['Outfit'] font-medium text-red-600 text-[11px]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-[6px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[12px]">Isi Testimoni</label>
                        <textarea name="isi" rows="3" placeholder="Isi testimoni..." class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[13px] p-[10px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors resize-none">{{ old('isi') }}</textarea>
                        @error('isi')
                        <p class="font-['Outfit'] font-medium text-red-600 text-[11px]">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex items-center gap-[8px]">
                        <input type="checkbox" name="aktif" id="testimoni-aktif" value="1" checked class="w-[16px] h-[16px] accent-[#1a5c2e]">
                        <label for="testimoni-aktif" class="font-['Outfit'] font-medium text-[#262626] text-[13px]">Tampilkan di website</label>
                    </div>
                    <button type="submit" class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[20px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                        Simpan Testimoni
                    </button>
                </form>
            </div>
        </div>
    </div>


</div>

@endsection
