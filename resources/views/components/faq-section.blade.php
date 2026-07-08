{{-- FAQ Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Pertanyaan Umum</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">FAQ</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Temukan jawaban atas pertanyaan yang sering diajukan seputar program, penerimaan santri, dan kehidupan di Pondok Pesantren Tahfizh Baitul Qur'an Camba.
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] lg:gap-[60px] items-start w-full">
        {{-- Column 1 --}}
        <div class="flex flex-col gap-[12px] flex-1 w-full">
            @foreach([
                [
                    'q' => 'Apakah ijazah dari pondok ini diakui negara?',
                    'a' => 'Ya. Pondok Pesantren Tahfizh Baitul Qur\'an Camba telah memiliki izin operasional resmi dan kewenangan penuh untuk menerbitkan ijazah yang diakui negara, setara dengan ijazah SMP (Wustha) dan SMA (Ulya).',
                ],
                [
                    'q' => 'Berapa lama program tahfizh untuk menyelesaikan 30 juz?',
                    'a' => 'Lama hafalan bergantung pada kemampuan dan kesungguhan setiap santri. Dengan program tahfizh terstruktur yang kami terapkan, rata-rata santri dapat menyelesaikan 30 juz dalam 3–4 tahun dengan bimbingan ustadz dan ustadzah bersanad.',
                ],
                [
                    'q' => 'Apakah ada program untuk santri lulusan SD?',
                    'a' => 'Ya. Pondok kami menerima santri lulusan SD (Sekolah Dasar) untuk mengikuti program Wustha (setara SMP), dan lulusan SMP untuk program Ulya (setara SMA). Keduanya dilengkapi dengan program tahfizh Al-Qur\'an.',
                ],
                [
                    'q' => 'Bagaimana cara mendaftar sebagai calon santri?',
                    'a' => 'Pendaftaran dapat dilakukan dengan menghubungi kami melalui WhatsApp di 082124880061 atau mengisi formulir kontak di halaman Hubungi Kami. Tim kami akan memandu Anda melalui proses pendaftaran dan persyaratan yang diperlukan.',
                ],
            ] as $i => $item)
            <div x-data="{ open: false }" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}"
                 class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
                <button
                    @click="open = !open"
                    class="w-full flex items-center justify-between gap-[16px] px-[24px] md:px-[30px] py-[20px] md:py-[24px] text-left cursor-pointer"
                    :class="open ? 'bg-primary-tint' : 'bg-white hover:bg-[#fff8f5]'"
                >
                    <span class="font-['Outfit'] font-semibold text-[#262626] text-[15px] md:text-[18px] leading-[1.5]">{{ $item['q'] }}</span>
                    <div class="bg-primary-wash border-2 border-[#262626] flex items-center justify-center p-[6px] rounded-[6px] shrink-0 transition-transform duration-200"
                         :class="open ? 'rotate-45 bg-primary' : ''">
                        <svg class="size-[18px] md:size-[20px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5V19M5 12H19"/>
                        </svg>
                    </div>
                </button>
                <div x-show="open" x-transition:enter="transition duration-200 ease-out"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition duration-150 ease-in"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="px-[24px] md:px-[30px] pb-[20px] md:pb-[24px]">
                    <hr class="border-[#e5e5e5] mb-[16px]">
                    <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[17px] leading-[1.6]">{{ $item['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Column 2 --}}
        <div class="flex flex-col gap-[12px] flex-1 w-full">
            @foreach([
                [
                    'q' => 'Apakah santri boleh membawa handphone ke pondok?',
                    'a' => 'Penggunaan handphone di pondok diatur secara ketat demi menjaga fokus belajar dan lingkungan islami yang kondusif. Santri tidak diperbolehkan membawa handphone ke dalam area pondok. Komunikasi dengan orang tua difasilitasi melalui sarana yang telah disediakan oleh pihak pondok.',
                ],
                [
                    'q' => 'Bagaimana sistem komunikasi santri dengan orang tua?',
                    'a' => 'Pondok menyediakan jadwal komunikasi rutin antara santri dan orang tua melalui telepon yang difasilitasi oleh pengasuh. Selain itu, orang tua dapat menghubungi pihak pondok kapan saja untuk mengetahui perkembangan santri. Pertemuan wali santri juga diselenggarakan secara berkala.',
                ],
                [
                    'q' => 'Apa saja kegiatan ekstrakurikuler yang tersedia?',
                    'a' => 'Pondok menyediakan beragam kegiatan ekstrakurikuler meliputi olahraga (futsal, takraw, voli), keterampilan dakwah, pidato dalam Bahasa Arab dan Inggris, pelatihan kepemimpinan (leadership), dan tarbiah rutin. Semua kegiatan dirancang untuk mengembangkan potensi santri secara menyeluruh.',
                ],
                [
                    'q' => 'Apakah ada beasiswa untuk santri berprestasi?',
                    'a' => 'Informasi mengenai program beasiswa dan keringanan biaya dapat ditanyakan langsung kepada pihak pondok. Silakan hubungi kami melalui WhatsApp di 082124880061 atau email ponpestahfizhbaitulqurancamba@gmail.com untuk informasi lebih lanjut.',
                ],
            ] as $i => $item)
            <div x-data="{ open: false }" data-aos="fade-up" data-aos-delay="{{ $i * 80 }}"
                 class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
                <button
                    @click="open = !open"
                    class="w-full flex items-center justify-between gap-[16px] px-[24px] md:px-[30px] py-[20px] md:py-[24px] text-left cursor-pointer"
                    :class="open ? 'bg-primary-tint' : 'bg-white hover:bg-[#fff8f5]'"
                >
                    <span class="font-['Outfit'] font-semibold text-[#262626] text-[15px] md:text-[18px] leading-[1.5]">{{ $item['q'] }}</span>
                    <div class="bg-primary-wash border-2 border-[#262626] flex items-center justify-center p-[6px] rounded-[6px] shrink-0 transition-transform duration-200"
                         :class="open ? 'rotate-45 bg-primary' : ''">
                        <svg class="size-[18px] md:size-[20px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 5V19M5 12H19"/>
                        </svg>
                    </div>
                </button>
                <div x-show="open" x-transition:enter="transition duration-200 ease-out"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition duration-150 ease-in"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="px-[24px] md:px-[30px] pb-[20px] md:pb-[24px]">
                    <hr class="border-[#e5e5e5] mb-[16px]">
                    <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[17px] leading-[1.6]">{{ $item['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
