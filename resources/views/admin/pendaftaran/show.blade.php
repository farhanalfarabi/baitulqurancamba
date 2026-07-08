@extends('admin.layouts.app')

@section('title', 'Detail Pendaftar')
@section('breadcrumb', 'Informasi lengkap calon santri')

@section('content')

{{-- Back Button --}}
<a href="/admin/pendaftaran" class="inline-flex items-center gap-[6px] bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] px-[14px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all mb-[20px]">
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
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Data Calon Santri</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                @foreach([
                    ['Nama Lengkap', 'Ahmad Fauzi bin Abdullah'],
                    ['Jenis Kelamin', 'Laki-laki (Putra)'],
                    ['Tempat Lahir', 'Makassar'],
                    ['Tanggal Lahir', '15 Januari 2010'],
                    ['Alamat Lengkap', 'Jl. Poros Camba No. 45, RT 02/RW 05, Camba, Maros, Sulawesi Selatan'],
                    ['Asal Sekolah', 'SMP Negeri 1 Camba'],
                    ['NIK', '7371012501100001'],
                    ['No. HP Santri', '0812345678901 (opsional)'],
                ] as [$label, $value])
                <div class="{{ $loop->iteration === 5 ? 'md:col-span-2' : '' }}">
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">{{ $label }}</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $value }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Data Ayah --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#cce8ff] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#4da6ff] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">2</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Data Ayah</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                @foreach([
                    ['Nama Ayah', 'Abdullah bin Ahmad'],
                    ['No. HP Ayah', '081234567890'],
                    ['Pekerjaan Ayah', 'Wiraswasta'],
                    ['Penghasilan Ayah', 'Rp 3.000.000 – Rp 4.000.000'],
                ] as [$label, $value])
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">{{ $label }}</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $value }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Data Ibu --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#e8d5f5] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#a366d9] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">3</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Data Ibu</h2>
            </div>
            <div class="p-[24px] grid grid-cols-1 md:grid-cols-2 gap-[16px]">
                @foreach([
                    ['Nama Ibu', 'Fatimah binti Umar'],
                    ['No. HP Ibu', '085234567890'],
                    ['Pekerjaan Ibu', 'Ibu Rumah Tangga'],
                    ['Penghasilan Ibu', '< Rp 1.000.000'],
                ] as [$label, $value])
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">{{ $label }}</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $value }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Informasi Tambahan --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="bg-[#d4f5e2] border-b-2 border-[#262626] px-[24px] py-[14px] flex items-center gap-[10px]">
                <div class="bg-[#1a7a45] border-2 border-[#262626] rounded-[6px] w-[28px] h-[28px] flex items-center justify-center">
                    <span class="font-['Raleway'] font-bold text-white text-[13px]">4</span>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#262626] text-[16px]">Informasi Tambahan</h2>
            </div>
            <div class="p-[24px] flex flex-col gap-[16px]">
                @foreach([
                    ['Tinggal Bersama', 'Orang Tua'],
                    ['Riwayat Belajar Mengaji', 'Sudah belajar mengaji di TPQ Al-Ikhlas sejak kelas 3 SD selama 4 tahun, metode Iqro dan Qiroati.'],
                    ['Hafalan Al-Qur\'an', 'Sudah hafal Juz 30 (Juz Amma) lengkap, sedang menghafal Juz 29.'],
                    ['Hobi', 'Membaca, Olahraga Futsal, Menggambar Kaligrafi'],
                    ['Prestasi Sekolah', 'Juara 2 Lomba MTQ tingkat Kabupaten tahun 2024, Juara 1 Matematika tingkat Sekolah 2023'],
                ] as [$label, $value])
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">{{ $label }}</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6]">{{ $value }}</p>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="flex flex-col gap-[20px]">

        {{-- Status Card --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[10px]">Status Pendaftaran</p>
            <span class="inline-block bg-[#fff3cc] border-2 border-[#262626] font-['Outfit'] font-bold text-[#856404] text-[13px] px-[14px] py-[6px] rounded-[8px] mb-[16px]">Menunggu Review</span>
            <div class="flex flex-col gap-[8px] pt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Tanggal Daftar</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">08 Juli 2026, 14:30</p>
            </div>
            <div class="flex flex-col gap-[8px] pt-[12px] mt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Program Pilihan</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">Tahfizh Intensif (30 Juz)</p>
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Tahun Masuk: 2026/2027</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] mb-[12px]">Aksi</p>
            <div class="flex flex-col gap-[10px]">
                <button class="bg-[#1a7a45] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                    ✓ Terima Pendaftar
                </button>
                <button class="bg-[#c53030] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                    ✗ Tolak Pendaftar
                </button>
                <button class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                    ← Pending
                </button>
            </div>
        </div>

        {{-- Dokumen --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] mb-[12px]">Dokumen</p>
            <div class="flex flex-col gap-[10px]">
                @foreach(['Foto KK', 'Transkrip Nilai', 'Rekaman Maryam 1-5', 'Foto Keluarga', 'Bukti Transfer'] as $doc)
                <a href="#" class="flex items-center justify-between bg-[#f9f9f9] border-2 border-[#262626] px-[12px] py-[10px] rounded-[8px] hover:bg-[#eee] transition-colors group">
                    <span class="font-['Outfit'] font-medium text-[#555] text-[13px]">{{ $doc }}</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px] text-[#888] group-hover:text-[#262626]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </a>
                @endforeach
            </div>
        </div>

    </div>

</div>

@endsection
