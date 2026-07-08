@extends('admin.layouts.app')

@section('title', 'Tambah Guru')
@section('breadcrumb', 'Input data tenaga pendidik baru')

@section('content')

<a href="/admin/guru" class="inline-flex items-center gap-[6px] bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] px-[14px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all mb-[20px]">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    Kembali
</a>

<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[24px] md:p-[32px] w-full">
    <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] mb-[24px]">Data Tenaga Pendidik Baru</h2>
    <form method="POST" action="{{ route('admin.guru.store') }}" enctype="multipart/form-data" class="flex flex-col gap-[20px]">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[16px]">
            <div class="md:col-span-2 lg:col-span-3 flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Nama lengkap beserta gelar"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('nama_lengkap')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Bidang Mengajar <span class="text-red-500">*</span></label>
                <input type="text" name="bidang_mengajar" value="{{ old('bidang_mengajar') }}" required placeholder="Contoh: Matematika, Tahfizh"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('bidang_mengajar')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Jenis Guru <span class="text-red-500">*</span></label>
                <select name="jenis_guru" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option value="" disabled {{ old('jenis_guru') ? '' : 'selected' }}>-- Pilih Jenis --</option>
                    <option value="Agama" {{ old('jenis_guru') === 'Agama' ? 'selected' : '' }}>Agama</option>
                    <option value="Umum" {{ old('jenis_guru') === 'Umum' ? 'selected' : '' }}>Umum</option>
                </select>
                @error('jenis_guru')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">No. HP <span class="text-red-500">*</span></label>
                <input type="tel" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08xxxxxxxxxx"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('no_hp')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Status</label>
                <select name="status" class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status') === 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Jenis Kelamin <span class="text-red-500">*</span></label>
                <div class="flex gap-[20px] items-center h-full">
                    <label class="flex items-center gap-[8px] cursor-pointer">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'checked' : '' }} required class="w-[16px] h-[16px] accent-[#1a5c2e] cursor-pointer">
                        <span class="font-['Outfit'] font-medium text-[#262626] text-[14px]">Laki-laki</span>
                    </label>
                    <label class="flex items-center gap-[8px] cursor-pointer">
                        <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'checked' : '' }} class="w-[16px] h-[16px] accent-[#1a5c2e] cursor-pointer">
                        <span class="font-['Outfit'] font-medium text-[#262626] text-[14px]">Perempuan</span>
                    </label>
                </div>
                @error('jenis_kelamin')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tempat Lahir <span class="text-red-500">*</span></label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Contoh: Maros"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('tempat_lahir')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tanggal Lahir <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('tanggal_lahir')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2 lg:col-span-3 flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Alamat <span class="text-red-500">*</span></label>
                <textarea name="alamat" rows="2" required placeholder="Alamat tempat tinggal"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors resize-none">{{ old('alamat') }}</textarea>
                @error('alamat')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                <input type="text" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir') }}" required placeholder="Contoh: S1 Pendidikan Agama Islam"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('pendidikan_terakhir')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tanggal Bergabung <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_bergabung" value="{{ old('tanggal_bergabung') }}" required
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('tanggal_bergabung')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('email')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Nama Bank</label>
                <input type="text" name="bank" value="{{ old('bank') }}" placeholder="Contoh: BRI"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('bank')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">No. Rekening</label>
                <input type="text" name="no_rekening" value="{{ old('no_rekening') }}" placeholder="Nomor rekening"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('no_rekening')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2 lg:col-span-3 flex flex-col gap-[6px]" x-data="{ preview: null, fileName: '' }">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Foto Guru</label>
                <label for="foto-guru" class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] flex flex-col items-center gap-[8px] cursor-pointer hover:border-[#1a5c2e] hover:bg-[#f0fff4] transition-colors">
                    <template x-if="preview">
                        <div class="flex flex-col items-center gap-[8px]">
                            <img :src="preview" class="w-[80px] h-[80px] object-cover rounded-[8px] border-2 border-[#262626]">
                            <span class="font-['Outfit'] font-medium text-[#555] text-[12px]" x-text="fileName"></span>
                        </div>
                    </template>
                    <template x-if="!preview">
                        <div class="flex flex-col items-center gap-[8px]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[28px] h-[28px] text-[#aaa]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span class="font-['Outfit'] font-medium text-[#888] text-[13px]">Klik untuk upload foto</span>
                        </div>
                    </template>
                    <input id="foto-guru" name="foto_guru" type="file" accept=".jpg,.jpeg,.png" class="hidden"
                        @change="const f = $event.target.files[0]; if (preview) URL.revokeObjectURL(preview); if (f) { preview = URL.createObjectURL(f); fileName = f.name; } else { preview = null; fileName = ''; }">
                </label>
                @error('foto_guru')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="flex gap-[12px] pt-[8px] border-t-2 border-[#eee]">
            <button type="submit"
                class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Simpan Data
            </button>
            <a href="/admin/guru"
               class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
