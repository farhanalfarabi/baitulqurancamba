@extends('admin.layouts.app')

@section('title', 'Edit Santri')
@section('breadcrumb', 'Perbarui data santri')

@section('content')

<a href="{{ route('admin.santri.index') }}" class="inline-flex items-center gap-[6px] bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] px-[14px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all mb-[20px]">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    Kembali
</a>

<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[24px] md:p-[32px] w-full">
    <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] mb-[24px]">Edit Data Santri</h2>
    <form action="{{ route('admin.santri.update', $santri) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-[24px]">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-[16px]">
            <div class="md:col-span-2 flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $santri->nama_lengkap) }}" required placeholder="Nama lengkap santri"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                @error('nama_lengkap')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Jenjang <span class="text-red-500">*</span></label>
                <select name="jenjang" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    @foreach(['SMP', 'SMA'] as $opt)
                    <option value="{{ $opt }}" {{ old('jenjang', $santri->jenjang) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                @error('jenjang')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Program <span class="text-red-500">*</span></label>
                <select name="program" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    @foreach(['Tahfizh Intensif', 'Regular', 'Tahsin', 'Takhassus'] as $opt)
                    <option value="{{ $opt }}" {{ old('program', $santri->program) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                @error('program')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tahun Masuk <span class="text-red-500">*</span></label>
                <select name="tahun_masuk" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    @foreach(range(now()->year, now()->year - 15) as $year)
                    <option value="{{ $year }}" {{ (int) old('tahun_masuk', $santri->tahun_masuk) === $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
                @error('tahun_masuk')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option value="aktif" {{ old('status', $santri->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="alumni" {{ old('status', $santri->status) === 'alumni' ? 'selected' : '' }}>Alumni</option>
                </select>
                @error('status')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2 flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Foto Santri</label>
                @if($santri->foto_santri)
                <div class="flex items-center gap-[12px] mb-[4px]">
                    <img src="{{ asset('storage/'.$santri->foto_santri) }}" alt="Foto {{ $santri->nama_lengkap }}" class="w-[56px] h-[56px] object-cover rounded-[8px] border-2 border-[#262626]">
                    <span class="font-['Outfit'] font-medium text-[#888] text-[12px]">Foto saat ini — upload file baru untuk mengganti</span>
                </div>
                @endif
                <label for="foto-santri" class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] flex flex-col items-center gap-[8px] cursor-pointer hover:border-[#1a5c2e] hover:bg-[#f0fff4] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[28px] h-[28px] text-[#aaa]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span class="font-['Outfit'] font-medium text-[#888] text-[13px]" x-data x-text="$refs.fotoSantri && $refs.fotoSantri.files.length ? $refs.fotoSantri.files[0].name : 'Klik untuk upload foto baru'"></span>
                    <input id="foto-santri" name="foto_santri" x-ref="fotoSantri" type="file" accept=".jpg,.jpeg,.png" class="hidden">
                </label>
                @error('foto_santri')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="border-t-2 border-[#eee] pt-[20px]">
            <h3 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[16px]">Data Pribadi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                        @foreach(['Laki-laki', 'Perempuan'] as $opt)
                        <option value="{{ $opt }}" {{ old('jenis_kelamin', $santri->jenis_kelamin) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    @error('jenis_kelamin')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($santri->tanggal_lahir)->format('Y-m-d')) }}" required
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('tanggal_lahir')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $santri->tempat_lahir) }}" required placeholder="Kota tempat lahir"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('tempat_lahir')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">No. HP Santri</label>
                    <input type="text" name="hp_santri" value="{{ old('hp_santri', $santri->hp_santri) }}" placeholder="Opsional"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('hp_santri')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Alamat <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="3" required placeholder="Alamat lengkap"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors resize-none">{{ old('alamat', $santri->alamat) }}</textarea>
                    @error('alamat')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="border-t-2 border-[#eee] pt-[20px]">
            <h3 class="font-['Raleway'] font-bold text-[#262626] text-[15px] mb-[4px]">Data Wali</h3>
            <p class="font-['Outfit'] font-medium text-[#888] text-[12px] mb-[16px]">Opsional — boleh dikosongkan jika data tidak tersedia (mis. santri lama)</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $santri->nama_ayah) }}" placeholder="Nama ayah"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('nama_ayah')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">No. HP Ayah</label>
                    <input type="text" name="hp_ayah" value="{{ old('hp_ayah', $santri->hp_ayah) }}" placeholder="No. HP ayah"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('hp_ayah')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $santri->nama_ibu) }}" placeholder="Nama ibu"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('nama_ibu')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-[6px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">No. HP Ibu</label>
                    <input type="text" name="hp_ibu" value="{{ old('hp_ibu', $santri->hp_ibu) }}" placeholder="No. HP ibu"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
                    @error('hp_ibu')<p class="font-['Outfit'] font-medium text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex gap-[12px] pt-[8px] border-t-2 border-[#eee]">
            <button type="submit"
                class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.santri.index') }}"
               class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
