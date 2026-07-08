{{-- Mission & Vision Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Visi & Misi</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Visi & Misi Pondok</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Landasan arah dan tujuan Pondok Pesantren Tahfizh Baitul Qur'an Camba dalam mencetak generasi Qur'ani.
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] items-stretch w-full">
        {{-- Kiri: Visi --}}
        <div data-aos="fade-right"
             class="bg-[#ff8d4d] border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[30px] md:p-[50px] rounded-[12px] shadow-[4px_4px_0px_#262626] lg:flex-1">
            <div class="bg-white border-2 border-[#262626] flex items-center justify-center p-[18px] rounded-[12px] w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[36px]">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                </svg>
            </div>
            <div class="flex flex-col gap-[12px]">
                <span class="font-['Outfit'] font-semibold text-white text-[13px] uppercase tracking-widest opacity-80">Visi</span>
                <h3 class="font-['Raleway'] font-extrabold text-white text-[32px] md:text-[42px] xl:text-[52px] leading-[1.2]">
                    "Mewujudkan Generasi Qur'ani yang Muhaffizh, Muballigh, Mujaahid"
                </h3>
            </div>
        </div>

        {{-- Kanan: 4 Misi --}}
        <div class="flex flex-col gap-[16px] md:gap-[20px] lg:flex-1">
            @php
            $misiIcons = [
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m-1.394-9.52a23.853 23.853 0 0 0-8.835-2.535" />',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />',
            ];
            $misiItems = [
                ['number' => '01', 'bg' => 'bg-[#ffdecc]', 'desc' => 'Mencetak generasi penghafal Al-Qur\'an yang tangguh dan memiliki niat besar untuk membumikan Al-Qur\'an.'],
                ['number' => '02', 'bg' => 'bg-[#cce8ff]', 'desc' => 'Melaksanakan kegiatan yang mendorong dan membantu santri dalam mengembangkan keterampilan dakwah, di internal maupun eksternal pondok pesantren.'],
                ['number' => '03', 'bg' => 'bg-[#ccffe8]', 'desc' => 'Menumbuhkan sikap kedisiplinan santri dalam menjalankan ajaran agama Islam dengan membentuk lingkungan yang religius.'],
                ['number' => '04', 'bg' => 'bg-[#fdf4e8]', 'desc' => 'Mengembangkan potensi santri dengan mengadakan kegiatan-kegiatan islami yang berisi pelatihan dan bimbingan berdasarkan potensi masing-masing.'],
            ];
            @endphp
            @foreach($misiItems as $i => $misi)
            <div data-aos="fade-left" data-aos-delay="{{ $i * 100 }}"
                 class="card-hover bg-white border-2 border-[#262626] flex items-start gap-[16px] md:gap-[20px] p-[24px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $misi['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] rounded-[12px] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[24px]">
                        {!! $misiIcons[$i] !!}
                    </svg>
                </div>
                <div class="flex flex-col gap-[6px] flex-1">
                    <span class="font-['Raleway'] font-extrabold text-[#e0e0e0] text-[28px] leading-none select-none">{{ $misi['number'] }}</span>
                    <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[17px] leading-[1.6]">{{ $misi['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
