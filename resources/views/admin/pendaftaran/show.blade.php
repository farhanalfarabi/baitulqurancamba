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
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Lengkap</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->nama_lengkap }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Jenis Kelamin</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->jenis_kelamin }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Tempat Lahir</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->tempat_lahir }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Tanggal Lahir</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->tanggal_lahir->translatedFormat('d F Y') }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Alamat Lengkap</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->alamat }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Asal Sekolah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->asal_sekolah }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">NIK</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->nik_santri ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. HP Santri</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->hp_santri ?? '-' }}</p>
                </div>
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
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Ayah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->nama_ayah }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. HP Ayah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->hp_ayah }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Pekerjaan Ayah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->pekerjaan_ayah }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Penghasilan Ayah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->penghasilan_ayah }}</p>
                </div>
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
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Nama Ibu</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->nama_ibu }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">No. HP Ibu</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->hp_ibu }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Pekerjaan Ibu</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->pekerjaan_ibu }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Penghasilan Ibu</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px]">{{ $pendaftaran->penghasilan_ibu }}</p>
                </div>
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
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Tinggal Bersama</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6]">{{ $pendaftaran->tinggal_bersama }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Riwayat Belajar Mengaji</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6]">{{ $pendaftaran->riwayat_mengaji }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Hafalan Al-Qur'an</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6]">{{ $pendaftaran->hafalan_quran }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Hobi</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6]">{{ $pendaftaran->hobi ?? '-' }}</p>
                </div>
                <div>
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[4px]">Prestasi Sekolah</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] leading-[1.6]">{{ $pendaftaran->prestasi }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="flex flex-col gap-[20px]">

        {{-- Status Card --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[10px]">Status Pendaftaran</p>
            <span class="inline-block {{ $pendaftaran->getStatusBadgeClass() }} border-2 border-[#262626] font-['Outfit'] font-bold text-[13px] px-[14px] py-[6px] rounded-[8px] mb-[16px]">
                {{ ucfirst($pendaftaran->status) }}
            </span>
            <div class="flex flex-col gap-[8px] pt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">No. Pendaftaran</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">{{ $pendaftaran->no_pendaftaran }}</p>
            </div>
            <div class="flex flex-col gap-[8px] pt-[12px] mt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Tanggal Daftar</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">{{ $pendaftaran->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>
            @if($pendaftaran->tanggal_verifikasi)
            <div class="flex flex-col gap-[8px] pt-[12px] mt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Tanggal Verifikasi</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">{{ $pendaftaran->tanggal_verifikasi->translatedFormat('d F Y, H:i') }}</p>
            </div>
            @endif
            <div class="flex flex-col gap-[8px] pt-[12px] mt-[12px] border-t-2 border-[#eee]">
                <p class="font-['Outfit'] font-medium text-[#888] text-[12px]">Pengisi Form</p>
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px]">{{ $pendaftaran->nama_pengisi }}</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] mb-[12px]">Aksi</p>
            <div class="flex flex-col gap-[10px]">
                @if($pendaftaran->status === 'menunggu')
                    <form method="POST" action="{{ route('admin.pendaftaran.approve', $pendaftaran) }}">
                        @csrf
                        <button type="submit" class="bg-[#1a7a45] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                            ✓ Terima Pendaftar
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.pendaftaran.reject', $pendaftaran) }}" x-data="{ showNote: false }">
                        @csrf
                        <button type="button" @click="showNote = !showNote" class="bg-[#c53030] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                            ✗ Tolak Pendaftar
                        </button>
                        <div x-show="showNote" x-transition class="mt-[10px]">
                            <textarea name="catatan" rows="3" placeholder="Catatan penolakan (opsional)" class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] p-[10px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors resize-none"></textarea>
                            <button type="submit" class="bg-[#c53030] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all w-full mt-[8px]">
                                Konfirmasi Tolak
                            </button>
                        </div>
                    </form>
                @endif

                @if($pendaftaran->status === 'diterima' && !$pendaftaran->santri)
                    <form method="POST" action="{{ route('admin.santri.from-pendaftaran', $pendaftaran) }}" x-data="{ showConvert: false }">
                        @csrf
                        <button type="button" @click="showConvert = !showConvert" class="bg-[#4da6ff] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                            → Jadikan Santri
                        </button>
                        <div x-show="showConvert" x-transition class="mt-[10px] flex flex-col gap-[8px]">
                            <select name="jenjang" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] p-[8px] rounded-[8px] focus:outline-none focus:border-[#4da6ff] transition-colors appearance-none">
                                <option value="" disabled selected>-- Pilih Jenjang --</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                            </select>
                            <select name="program" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] p-[8px] rounded-[8px] focus:outline-none focus:border-[#4da6ff] transition-colors appearance-none">
                                <option value="" disabled selected>-- Pilih Program --</option>
                                <option value="Tahfizh Intensif">Tahfizh Intensif</option>
                                <option value="Regular">Regular</option>
                                <option value="Tahsin">Tahsin</option>
                                <option value="Takhassus">Takhassus</option>
                            </select>
                            <select name="tahun_masuk" required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] p-[8px] rounded-[8px] focus:outline-none focus:border-[#4da6ff] transition-colors appearance-none">
                                <option value="" disabled selected>-- Pilih Tahun Masuk --</option>
                                @foreach(range(now()->year, now()->year - 15) as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-[#4da6ff] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all w-full">
                                Konfirmasi Jadikan Santri
                            </button>
                        </div>
                    </form>
                @endif

                @if($pendaftaran->status !== 'menunggu')
                    <form method="POST" action="{{ route('admin.pendaftaran.pending', $pendaftaran) }}">
                        @csrf
                        <button type="submit" class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full">
                            ← Kembalikan ke Menunggu
                        </button>
                    </form>
                @endif

                @if($pendaftaran->santri)
                    <a href="{{ route('admin.santri.edit', $pendaftaran->santri) }}" class="bg-[#a366d9] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[16px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all w-full block text-center">
                        Lihat Data Santri
                    </a>
                @endif

                @if($pendaftaran->catatan_admin)
                <div class="mt-[12px] pt-[12px] border-t-2 border-[#eee]">
                    <p class="font-['Outfit'] font-semibold text-[#888] text-[12px] mb-[6px]">Catatan Admin</p>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[13px] leading-[1.6]">{{ $pendaftaran->catatan_admin }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Dokumen --}}
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[20px]">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] mb-[12px]">Dokumen</p>
            <div class="flex flex-col gap-[10px]">
                @php
                    $documents = [
                        ['label' => 'Foto KK', 'field' => 'foto_kk'],
                        ['label' => 'Transkrip Nilai', 'field' => 'foto_transkrip'],
                        ['label' => 'Rekaman Maryam 1-5', 'field' => 'rekaman_maryam'],
                        ['label' => 'Foto Keluarga', 'field' => 'foto_keluarga'],
                        ['label' => 'Bukti Transfer', 'field' => 'bukti_transfer'],
                    ];
                @endphp

                @foreach($documents as $doc)
                    @if($pendaftaran->{$doc['field']})
                        <a href="{{ Storage::url($pendaftaran->{$doc['field']}) }}" target="_blank" class="flex items-center justify-between bg-[#f9f9f9] border-2 border-[#262626] px-[12px] py-[10px] rounded-[8px] hover:bg-[#eee] transition-colors group">
                            <span class="font-['Outfit'] font-medium text-[#555] text-[13px]">{{ $doc['label'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px] text-[#888] group-hover:text-[#262626]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </a>
                    @else
                        <div class="flex items-center justify-between bg-[#fafafa] border-2 border-[#e0e0e0] px-[12px] py-[10px] rounded-[8px] opacity-50">
                            <span class="font-['Outfit'] font-medium text-[#aaa] text-[13px]">{{ $doc['label'] }}</span>
                            <span class="font-['Outfit'] font-medium text-[#aaa] text-[11px]">Tidak ada</span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

    </div>

</div>

@endsection
