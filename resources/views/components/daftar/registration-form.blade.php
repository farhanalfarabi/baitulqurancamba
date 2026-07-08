{{-- Registration Form Section --}}
<section
    x-data="{
        submitted: false,
        loading: false,
        noPendaftaran: '',
        errors: {},
        async submit(event) {
            this.loading = true;
            this.errors = {};

            const formData = new FormData(event.target);

            try {
                const response = await fetch('{{ route('pendaftaran.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });

                const data = await response.json();

                if (data.success) {
                    this.noPendaftaran = data.no_pendaftaran;
                    this.submitted = true;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    this.errors = data.errors || {};
                    if (data.message) alert(data.message);
                }
            } catch (e) {
                alert('Gagal mengirim formulir. Silakan coba lagi.');
            } finally {
                this.loading = false;
            }
        }
    }"
    class="w-full flex flex-col gap-[40px] md:gap-[60px] py-[60px] md:py-[100px]"
>

    {{-- Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] max-w-[780px]">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px] w-fit">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Pendaftaran Santri Baru</p>
        </div>
        <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3]">Formulir Pendaftaran Santri</h1>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5]">
            Isi formulir berikut dengan lengkap dan benar. Setelah formulir dikirim, tim kami akan menghubungi Anda via WhatsApp dalam 1Ã—24 jam untuk konfirmasi dan informasi selanjutnya.
        </p>
    </div>

    {{-- Success State --}}
    <div x-show="submitted" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display:none;">
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[6px_6px_0px_#262626] p-[40px] md:p-[60px] flex flex-col items-center gap-[24px] text-center max-w-[680px] mx-auto">
            {{-- Icon check --}}
            <div class="bg-[#d4f5e2] border-2 border-[#262626] rounded-full w-[80px] h-[80px] flex items-center justify-center shadow-[4px_4px_0px_#262626]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[40px] h-[40px] text-[#1a7a45]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <div class="flex flex-col gap-[10px]">
                <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[28px] md:text-[36px] leading-[1.3]">Pendaftaran Berhasil Dikirim!</h2>
                <p class="font-['Outfit'] font-medium text-[#555] text-[16px] md:text-[18px] leading-[1.6]">
                    Terima kasih telah mendaftarkan putra/putri Anda ke Pondok Pesantren Tahfizh Baitul Qur'an Camba.
                </p>
            </div>

            {{-- Nomor pendaftaran --}}
            <div class="bg-primary-wash border-2 border-[#262626] rounded-[10px] px-[28px] py-[18px] flex flex-col gap-[4px] shadow-[3px_3px_0px_#262626]">
                <p class="font-['Outfit'] font-medium text-[#555] text-[14px] leading-[1.5]">Nomor Pendaftaran Anda</p>
                <p class="font-['Raleway'] font-bold text-primary text-[26px] md:text-[32px] leading-[1.2]" x-text="noPendaftaran"></p>
            </div>

            <p class="font-['Outfit'] font-medium text-[#555] text-[15px] md:text-[16px] leading-[1.6]">
                Simpan nomor pendaftaran ini sebagai bukti. Tim kami akan menghubungi Anda melalui <strong class="text-[#262626]">WhatsApp</strong> dalam <strong class="text-[#262626]">1Ã—24 jam</strong> untuk konfirmasi dan informasi selanjutnya.
            </p>

            <a href="/"
                class="bg-primary border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[36px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all inline-block">
                Kembali ke Beranda
            </a>
        </div>
    </div>

    {{-- Form --}}
    <div x-show="!submitted" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[6px_6px_0px_#262626] p-[30px] md:p-[50px] xl:p-[60px]">
            <form @submit.prevent="submit($event)" class="flex flex-col gap-[48px] md:gap-[60px]">
                @csrf

                {{-- SECTION 1: DATA CALON SANTRI --}}
                <div class="flex flex-col gap-[24px] md:gap-[30px]">
                    <div class="flex items-center gap-[14px]">
                        <div class="bg-primary border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0 shadow-[3px_3px_0px_#262626]">
                            <span class="font-['Raleway'] font-bold text-[#262626] text-[18px]">1</span>
                        </div>
                        <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Data Calon Santri</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px] md:gap-[24px]">
                        {{-- Nama Lengkap --}}
                        <div class="md:col-span-2 flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" required placeholder="Masukkan nama lengkap santri"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="md:col-span-2 flex flex-col gap-[10px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <div class="flex gap-[24px] md:gap-[32px]">
                                <label class="flex items-center gap-[10px] cursor-pointer">
                                    <input type="radio" name="jenis_kelamin" value="Laki-laki" required
                                        class="w-[20px] h-[20px] accent-primary cursor-pointer">
                                    <span class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px]">Putra</span>
                                </label>
                                <label class="flex items-center gap-[10px] cursor-pointer">
                                    <input type="radio" name="jenis_kelamin" value="Perempuan"
                                        class="w-[20px] h-[20px] accent-primary cursor-pointer">
                                    <span class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px]">Putri</span>
                                </label>
                            </div>
                        </div>

                        {{-- Tempat Lahir --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" required placeholder="Contoh: Makassar"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_lahir" required
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Alamat Lengkap --}}
                        <div class="md:col-span-2 flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat" rows="3" required placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Provinsi"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
                        </div>

                        {{-- Asal Sekolah --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Asal Sekolah / Madrasah <span class="text-red-500">*</span></label>
                            <input type="text" name="asal_sekolah" required placeholder="Nama sekolah asal santri"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- NIK Calon Santri --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">NIK Calon Santri <span class="text-red-500">*</span></label>
                            <input type="text" name="nik_santri" required placeholder="16 digit NIK sesuai KTP/KK"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- No. HP Santri --}}
                        <div class="md:col-span-2 flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">No. HP Santri</label>
                            <input type="tel" name="hp_santri" placeholder="Kosongkan jika belum memiliki HP"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>
                    </div>
                </div>


                {{-- Divider --}}
                <div class="border-t-2 border-dashed border-[#e0e0e0]"></div>

                {{-- SECTION 2: DATA AYAH --}}
                <div class="flex flex-col gap-[24px] md:gap-[30px]">
                    <div class="flex items-center gap-[14px]">
                        <div class="bg-[#cce8ff] border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0 shadow-[3px_3px_0px_#262626]">
                            <span class="font-['Raleway'] font-bold text-[#262626] text-[18px]">2</span>
                        </div>
                        <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Data Ayah</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px] md:gap-[24px]">
                        {{-- Nama Ayah --}}
                        <div class="md:col-span-2 flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Nama Ayah <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_ayah" required placeholder="Nama lengkap ayah"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- No. HP Ayah --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">No. HP Ayah <span class="text-red-500">*</span></label>
                            <input type="tel" name="hp_ayah" required placeholder="Contoh: 0812xxxx"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Pekerjaan Ayah --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Pekerjaan Ayah <span class="text-red-500">*</span></label>
                            <input type="text" name="pekerjaan_ayah" required placeholder="Contoh: Wiraswasta, PNS"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Penghasilan Ayah --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Penghasilan Ayah <span class="text-red-500">*</span></label>
                            <select name="penghasilan_ayah" required
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors appearance-none cursor-pointer">
                                <option value="" disabled selected>-- Pilih Penghasilan --</option>
                                <option value="lt1jt">&lt; Rp 1.000.000</option>
                                <option value="1-2jt">Rp 1.000.000 &ndash; Rp 2.000.000</option>
                                <option value="2-3jt">Rp 2.000.000 &ndash; Rp 3.000.000</option>
                                <option value="3-4jt">Rp 3.000.000 &ndash; Rp 4.000.000</option>
                                <option value="4-5jt">Rp 4.000.000 &ndash; Rp 5.000.000</option>
                                <option value="gt5jt">Rp 5.000.000 ke atas</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t-2 border-dashed border-[#e0e0e0]"></div>

                {{-- SECTION 3: DATA IBU --}}
                <div class="flex flex-col gap-[24px] md:gap-[30px]">
                    <div class="flex items-center gap-[14px]">
                        <div class="bg-[#e8d5f5] border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0 shadow-[3px_3px_0px_#262626]">
                            <span class="font-['Raleway'] font-bold text-[#262626] text-[18px]">3</span>
                        </div>
                        <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Data Ibu</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px] md:gap-[24px]">
                        {{-- Nama Ibu --}}
                        <div class="md:col-span-2 flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Nama Ibu <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_ibu" required placeholder="Nama lengkap ibu"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- No. HP Ibu --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">No. HP Ibu <span class="text-red-500">*</span></label>
                            <input type="tel" name="hp_ibu" required placeholder="Contoh: 0812xxxx"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Pekerjaan Ibu --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Pekerjaan Ibu <span class="text-red-500">*</span></label>
                            <input type="text" name="pekerjaan_ibu" required placeholder="Contoh: Ibu Rumah Tangga, Guru"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Penghasilan Ibu --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Penghasilan Ibu <span class="text-red-500">*</span></label>
                            <select name="penghasilan_ibu" required
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors appearance-none cursor-pointer">
                                <option value="" disabled selected>-- Pilih Penghasilan --</option>
                                <option value="lt1jt">&lt; Rp 1.000.000</option>
                                <option value="1-2jt">Rp 1.000.000 &ndash; Rp 2.000.000</option>
                                <option value="2-3jt">Rp 2.000.000 &ndash; Rp 3.000.000</option>
                                <option value="3-4jt">Rp 3.000.000 &ndash; Rp 4.000.000</option>
                                <option value="4-5jt">Rp 4.000.000 &ndash; Rp 5.000.000</option>
                                <option value="gt5jt">Rp 5.000.000 ke atas</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t-2 border-dashed border-[#e0e0e0]"></div>

                {{-- SECTION 4: INFORMASI TAMBAHAN --}}
                <div class="flex flex-col gap-[24px] md:gap-[30px]">
                    <div class="flex items-center gap-[14px]">
                        <div class="bg-[#d4f5e2] border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0 shadow-[3px_3px_0px_#262626]">
                            <span class="font-['Raleway'] font-bold text-[#262626] text-[18px]">4</span>
                        </div>
                        <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Informasi Tambahan</h3>
                    </div>

                    <div class="flex flex-col gap-[20px] md:gap-[24px]">
                        {{-- Tinggal Bersama --}}
                        <div class="flex flex-col gap-[10px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Tinggal Bersama <span class="text-red-500">*</span></label>
                            <div class="flex gap-[24px] md:gap-[32px]">
                                <label class="flex items-center gap-[10px] cursor-pointer">
                                    <input type="radio" name="tinggal_bersama" value="orang_tua" required
                                        class="w-[20px] h-[20px] accent-primary cursor-pointer">
                                    <span class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px]">Orang Tua</span>
                                </label>
                                <label class="flex items-center gap-[10px] cursor-pointer">
                                    <input type="radio" name="tinggal_bersama" value="wali"
                                        class="w-[20px] h-[20px] accent-primary cursor-pointer">
                                    <span class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px]">Wali</span>
                                </label>
                            </div>
                        </div>

                        {{-- Riwayat Belajar Mengaji --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Sebelum daftar pesantren, sudah pernah belajar mengaji sebelumnya? Di mana? Jelaskan. <span class="text-red-500">*</span></label>
                            <textarea name="riwayat_mengaji" rows="4" required placeholder="Ceritakan pengalaman belajar mengaji Anda..."
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
                        </div>

                        {{-- Hafalan Al-Quran --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Sudah punya Hafalan Al-Qur'an? Kalau sudah, berapa banyak? <span class="text-red-500">*</span></label>
                            <textarea name="hafalan_quran" rows="3" required placeholder="Contoh: Sudah hafal Juz 30, atau belum ada hafalan"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
                        </div>

                        {{-- Hobi --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Hobi</label>
                            <input type="text" name="hobi" placeholder="Tuliskan hobi Anda"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        </div>

                        {{-- Prestasi Sekolah --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Tuliskan prestasi di sekolah sebelumnya, kalau tidak ada tulis 'Belum ada' <span class="text-red-500">*</span></label>
                            <textarea name="prestasi" rows="3" required placeholder="Contoh: Juara 1 lomba matematika tingkat kabupaten, atau Belum ada"
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t-2 border-dashed border-[#e0e0e0]"></div>

                {{-- SECTION 5: UPLOAD DOKUMEN --}}
                <div class="flex flex-col gap-[24px] md:gap-[30px]">
                    <div class="flex items-center gap-[14px]">
                        <div class="bg-[#fff3cc] border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0 shadow-[3px_3px_0px_#262626]">
                            <span class="font-['Raleway'] font-bold text-[#262626] text-[18px]">5</span>
                        </div>
                        <div class="flex flex-col gap-[2px]">
                            <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Upload Dokumen</h3>
                            <p class="font-['Outfit'] font-medium text-[#59595a] text-[13px] md:text-[15px] leading-[1.5]">Format: JPG, PNG, atau PDF. Maks 10 MB per file.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px] md:gap-[24px]">
                        {{-- Foto Kartu Keluarga --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Foto Kartu Keluarga <span class="text-red-500">*</span></label>
                            <label class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] md:p-[24px] flex flex-col items-center gap-[10px] cursor-pointer hover:border-primary hover:bg-primary-wash transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#59595a] group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                <span class="font-['Outfit'] font-medium text-[#59595a] text-[14px] text-center group-hover:text-primary transition-colors">Klik untuk upload foto KK</span>
                                <input type="file" name="foto_kk" required accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                            </label>
                        </div>

                        {{-- Foto Transkrip Nilai --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Foto Transkrip Nilai Ujian Akhir <span class="text-red-500">*</span></label>
                            <label class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] md:p-[24px] flex flex-col items-center gap-[10px] cursor-pointer hover:border-primary hover:bg-primary-wash transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#59595a] group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                <span class="font-['Outfit'] font-medium text-[#59595a] text-[14px] text-center group-hover:text-primary transition-colors">Klik untuk upload transkrip nilai</span>
                                <input type="file" name="foto_transkrip" accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                            </label>
                        </div>

                        {{-- Rekaman Bacaan Surah Maryam --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Rekaman Bacaan Surah Maryam Ayat 1-5 <span class="text-red-500">*</span></label>
                            <label class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] md:p-[24px] flex flex-col items-center gap-[10px] cursor-pointer hover:border-primary hover:bg-primary-wash transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#59595a] group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                <span class="font-['Outfit'] font-medium text-[#59595a] text-[14px] text-center group-hover:text-primary transition-colors">Upload file audio/video atau dokumen</span>
                                <input type="file" name="rekaman_maryam" accept=".mp3,.mp4,.m4a,.ogg,.wav,.pdf" class="hidden">
                            </label>
                        </div>

                        {{-- Foto Bersama Keluarga --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Foto Bersama Keluarga atau Wali <span class="text-red-500">*</span></label>
                            <label class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] md:p-[24px] flex flex-col items-center gap-[10px] cursor-pointer hover:border-primary hover:bg-primary-wash transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#59595a] group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                <span class="font-['Outfit'] font-medium text-[#59595a] text-[14px] text-center group-hover:text-primary transition-colors">Klik untuk upload foto keluarga</span>
                                <input type="file" name="foto_keluarga" accept=".jpg,.jpeg,.png" class="hidden">
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t-2 border-dashed border-[#e0e0e0]"></div>

                {{-- SECTION 6: BIAYA FORMULIR --}}
                <div class="flex flex-col gap-[24px] md:gap-[30px]">
                    <div class="flex items-center gap-[14px]">
                        <div class="bg-[#ffd5e5] border-2 border-[#262626] rounded-[8px] w-[40px] h-[40px] flex items-center justify-center shrink-0 shadow-[3px_3px_0px_#262626]">
                            <span class="font-['Raleway'] font-bold text-[#262626] text-[18px]">6</span>
                        </div>
                        <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Biaya Formulir</h3>
                    </div>

                    <div class="flex flex-col gap-[20px] md:gap-[24px]">
                        {{-- Info box --}}
                        <div class="bg-primary-wash border-2 border-[#262626] rounded-[10px] p-[20px] md:p-[24px] flex flex-col gap-[16px]">
                            <h4 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[20px] leading-[1.3]">Biaya Formulir Non Digital</h4>
                            <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[16px] leading-[1.6]">
                                Biaya formulir sebesar <strong class="text-[#262626]">Rp 200.000</strong> akan diberikan ketika tes offline di pesantren. Dapat dibayar melalui rekening berikut:
                            </p>
                            {{-- Bank info card --}}
                            <div class="bg-white border-2 border-[#262626] rounded-[8px] p-[16px] shadow-[3px_3px_0px_#262626] flex flex-col gap-[4px]">
                                <p class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[14px] md:text-[15px] leading-[1.5]">Bank BRI</p>
                                <p class="font-['Raleway'] font-bold text-[#262626] text-[20px] md:text-[24px] leading-[1.3] tracking-wider">496501013336533</p>
                                <p class="font-['Outfit'] font-medium text-[#59595a] text-[14px] md:text-[15px] leading-[1.5]">A.N. Baitul Qur'an Camba</p>
                            </div>
                        </div>

                        {{-- Upload Bukti Transfer --}}
                        <div class="flex flex-col gap-[8px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Upload Bukti Transfer <span class="text-red-500">*</span></label>
                            <label class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] md:p-[24px] flex flex-col items-center gap-[10px] cursor-pointer hover:border-primary hover:bg-primary-wash transition-colors group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#59595a] group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                <span class="font-['Outfit'] font-medium text-[#59595a] text-[14px] text-center group-hover:text-primary transition-colors">Klik untuk upload bukti transfer</span>
                                <input type="file" name="bukti_transfer" required accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                            </label>
                        </div>

                        {{-- Konfirmasi Pembayaran --}}
                        <div class="flex flex-col gap-[10px]">
                            <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Konfirmasi Pembayaran <span class="text-red-500">*</span></label>
                            <div class="flex flex-col gap-[12px]">
                                <label class="flex items-start gap-[10px] cursor-pointer">
                                    <input type="radio" name="konfirmasi_bayar" value="sudah" required
                                        class="w-[20px] h-[20px] accent-primary cursor-pointer mt-[2px] shrink-0">
                                    <span class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] leading-[1.5]">Sudah &mdash; bukti transfer sudah diupload</span>
                                </label>
                                <label class="flex items-start gap-[10px] cursor-pointer">
                                    <input type="radio" name="konfirmasi_bayar" value="belum"
                                        class="w-[20px] h-[20px] accent-primary cursor-pointer mt-[2px] shrink-0">
                                    <span class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] leading-[1.5]">Belum, akan dibayar ketika tes offline di pesantren</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="border-t-2 border-dashed border-[#e0e0e0]"></div>

                {{-- Nama Pengisi Formulir --}}
                <div class="flex flex-col gap-[8px]">
                    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">Nama Pengisi Formulir <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pengisi" required placeholder="Nama lengkap Anda sebagai pengisi formulir ini"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[17px] p-[14px] md:p-[18px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                </div>

                {{-- Checkbox Persetujuan --}}
                <div class="flex flex-col gap-[10px]">
                    <label class="flex items-start gap-[12px] cursor-pointer">
                        <input type="checkbox" name="persetujuan" required
                            class="w-[20px] h-[20px] accent-primary cursor-pointer mt-[2px] shrink-0">
                        <span class="font-['Outfit'] font-medium text-[#333] text-[14px] md:text-[16px] leading-[1.6]">
                            Saya menyatakan bahwa data yang saya isi adalah benar dan dapat dipertanggungjawabkan. Saya memahami bahwa data palsu dapat menyebabkan pembatalan pendaftaran.
                        </span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit"
                    class="bg-primary border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[20px] px-[40px] py-[16px] md:py-[20px] rounded-[8px] shadow-[4px_4px_0px_#262626] w-full hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all flex items-center justify-center gap-[12px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    Kirim Formulir Pendaftaran
                </button>

            </form>
        </div>
    </div>

</section>
