{{-- Contact Info + Form Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">

    {{-- Contact Info Cards --}}
    <div class="flex flex-col lg:flex-row gap-[40px] lg:gap-[80px] items-start w-full">
        {{-- Left: Info --}}
        <div class="w-full lg:w-[480px] xl:w-[540px] flex flex-col gap-[30px] md:gap-[40px] shrink-0">
            <div class="flex flex-col gap-[10px] md:gap-[20px]">
                <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px] w-fit">
                    <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Hubungi Kami</p>
                </div>
                <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3]">Jangan Ragu untuk Menghubungi Kami</h2>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5]">
                    Kami terbuka untuk segala pertanyaan, konsultasi, dan informasi lebih lanjut mengenai Pondok Pesantren Tahfizh Baitul Qur'an Camba. Hubungi kami melalui salah satu cara berikut.
                </p>
            </div>

            {{-- Contact Details --}}
            <div class="flex flex-col gap-[14px] md:gap-[16px]">
                @foreach([
                    [
                        'icon'  => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                        'label' => 'Alamat Email',
                        'value' => 'ponpestahfizhbaitulqurancamba@gmail.com',
                        'bg'    => 'bg-[#ffdecc]',
                    ],
                    [
                        'icon'  => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
                        'label' => 'Nomor Telepon',
                        'value' => '082124880061',
                        'bg'    => 'bg-[#cce8ff]',
                    ],
                    [
                        'icon'  => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
                        'label' => 'Lokasi',
                        'value' => 'Jumpulu, Link. Mallisu, Kel. Cempaniga, Kec. Camba, Kab. Maros, Sulawesi Selatan',
                        'bg'    => 'bg-[#ccffe8]',
                    ],
                    [
                        'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                        'label' => 'Jam Operasional',
                        'value' => 'Senin – Jumat, 08.00 – 16.00 WITA',
                        'bg'    => 'bg-[#fdf4e8]',
                    ],
                ] as $info)
                <div class="bg-white border-2 border-[#262626] flex gap-[16px] items-center p-[16px] md:p-[20px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                    <div class="{{ $info['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[10px] md:p-[12px] rounded-[10px] shrink-0">
                        <svg class="size-[22px] md:size-[26px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $info['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex flex-col gap-[2px]">
                        <p class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px] leading-[1.5]">{{ $info['label'] }}</p>
                        <p class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[16px] leading-[1.5]">{{ $info['value'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Social Media --}}
            <div class="flex gap-[12px] items-center">
                <a href="https://instagram.com/baitulqurancambaofficial" target="_blank"
                   class="bg-[#ffdecc] border-2 border-[#262626] flex items-center gap-[10px] px-[16px] py-[12px] rounded-[10px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all"
                   aria-label="Instagram">
                    <svg class="size-[22px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                    </svg>
                    <span class="font-['Outfit'] font-medium text-[#262626] text-[14px]">@baitulqurancambaofficial</span>
                </a>
            </div>
        </div>

        {{-- Right: Contact Form --}}
        <div class="w-full flex-1 flex flex-col isolate"
            x-data="{
                submitted: false,
                loading: false,
                errors: {},
                async submit(event) {
                    this.loading = true;
                    this.errors = {};

                    const formData = new FormData(event.target);

                    try {
                        const response = await fetch('{{ route('kontak.store') }}', {
                            method: 'POST',
                            body: formData,
                            headers: { 'Accept': 'application/json' }
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.submitted = true;
                            event.target.reset();
                            this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        } else {
                            this.errors = data.errors || {};
                            const messages = Object.values(this.errors).flat();
                            if (messages.length) {
                                await alertDialog({ title: 'Formulir Gagal Dikirim', message: messages.join('\n'), variant: 'danger' });
                            } else if (data.message) {
                                await alertDialog({ title: 'Formulir Gagal Dikirim', message: data.message, variant: 'danger' });
                            }
                        }
                    } catch (e) {
                        await alertDialog({ title: 'Terjadi Kesalahan', message: 'Gagal mengirim formulir. Silakan coba lagi.', variant: 'danger' });
                    } finally {
                        this.loading = false;
                    }
                }
            }">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[30px] md:gap-[50px] p-[24px] md:p-[60px] xl:p-[100px] rounded-[12px] shadow-[8px_8px_0px_1px_#1e1e1e] w-full">
                {{-- Form Header --}}
                <div class="flex flex-col gap-[10px] md:gap-[16px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[28px] md:text-[36px] leading-[1.3]">Formulir Kontak</h3>
                    <p class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[18px] leading-[1.5]">Informasi Calon Santri</p>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">
                        Jika Anda memiliki pertanyaan atau ingin mendapatkan informasi lebih lanjut mengenai Pondok Pesantren Tahfizh Baitul Qur'an Camba, silakan isi formulir di bawah ini. Kami akan segera merespons pesan Anda.
                    </p>
                </div>

                {{-- Success Message --}}
                <div x-show="submitted" x-cloak x-transition
                    class="bg-[#d4f5e2] border-2 border-[#262626] rounded-[10px] p-[20px] md:p-[24px] flex items-center gap-[14px] shadow-[4px_4px_0px_#262626]">
                    <svg class="size-[28px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="#1a7a45" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="font-['Outfit'] font-semibold text-[#1a7a45] text-[15px] md:text-[16px] leading-[1.5]">Pesan berhasil dikirim! Kami akan segera menghubungi Anda.</p>
                </div>

                {{-- Form --}}
                <form @submit.prevent="submit($event)" class="flex flex-col gap-[24px] md:gap-[30px]">
                    @csrf
                    {{-- Nama Wali --}}
                    <div class="flex flex-col gap-[10px] md:gap-[14px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Nama Orang Tua / Wali <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_wali" required placeholder="Masukkan nama orang tua / wali"
                            class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        <p x-show="errors.nama_wali" x-cloak class="font-['Outfit'] font-medium text-red-600 text-[13px]" x-text="errors.nama_wali?.[0]"></p>
                    </div>

                    {{-- Nomor HP --}}
                    <div class="flex flex-col gap-[10px] md:gap-[14px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="tel" name="no_telepon" required placeholder="Masukkan nomor telepon / WhatsApp"
                            class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors">
                        <p x-show="errors.no_telepon" x-cloak class="font-['Outfit'] font-medium text-red-600 text-[13px]" x-text="errors.no_telepon?.[0]"></p>
                    </div>

                    {{-- Program yang Diminati --}}
                    <div class="flex flex-col gap-[10px] md:gap-[14px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Program yang Diminati <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="program_diminati" required
                                class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full appearance-none focus:outline-none focus:border-primary transition-colors cursor-pointer">
                                <option value="" disabled selected>Pilih program</option>
                                <option value="wustha">Wustha (Setara SMP)</option>
                                <option value="ulya">Ulya (Setara SMA)</option>
                                <option value="tahfidz">Program Tahfizh</option>
                            </select>
                            <div class="absolute right-[16px] md:right-[24px] top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="size-[20px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 9l6 6 6-6"/>
                                </svg>
                            </div>
                        </div>
                        <p x-show="errors.program_diminati" x-cloak class="font-['Outfit'] font-medium text-red-600 text-[13px]" x-text="errors.program_diminati?.[0]"></p>
                    </div>

                    {{-- Pesan --}}
                    <div class="flex flex-col gap-[10px] md:gap-[14px]">
                        <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[16px] md:text-[20px] leading-[1.5]">Pesan / Pertanyaan <span class="text-red-500">*</span></label>
                        <textarea name="pesan" rows="5" required placeholder="Tuliskan pertanyaan atau pesan Anda di sini..."
                            class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[16px] md:text-[18px] p-[16px] md:p-[24px] rounded-[8px] w-full focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
                        <p x-show="errors.pesan" x-cloak class="font-['Outfit'] font-medium text-red-600 text-[13px]" x-text="errors.pesan?.[0]"></p>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" :disabled="loading"
                        class="bg-primary border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[16px] md:text-[20px] px-[40px] py-[16px] md:py-[20px] rounded-[8px] shadow-[4px_4px_0px_#262626] w-full hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all disabled:opacity-60 disabled:pointer-events-none">
                        <span x-text="loading ? 'Mengirim...' : 'Kirim Pesan'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
