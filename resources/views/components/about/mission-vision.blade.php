{{-- Mission & Vision Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Visi & Misi</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Visi & Misi Pondok</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Landasan arah dan tujuan Pondok Pesantren Tahfizh Baitul Qur'an Camba dalam mencetak generasi Qur'ani.
        </p>
    </div>

    {{-- Two Column Layout: Visi (left) + Misi (right) --}}
    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] items-stretch w-full">

        {{-- Kiri: Visi --}}
        <div data-aos="fade-right"
             class="bg-[#ff8d4d] border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[30px] md:p-[50px] rounded-[12px] shadow-[4px_4px_0px_#262626] lg:flex-1">
            <div class="bg-white border-2 border-[#262626] flex items-center justify-center p-[18px] rounded-[12px] w-fit text-[36px]">
                🌟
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
            @foreach([
                ['number' => '01', 'emoji' => '📖', 'bg' => 'bg-[#ffdecc]', 'desc' => 'Mencetak generasi penghafal Al-Qur\'an yang tangguh dan memiliki niat besar untuk membumikan Al-Qur\'an.'],
                ['number' => '02', 'emoji' => '🎤', 'bg' => 'bg-[#cce8ff]', 'desc' => 'Melaksanakan kegiatan yang mendorong dan membantu santri dalam mengembangkan keterampilan dakwah, di internal maupun eksternal pondok pesantren.'],
                ['number' => '03', 'emoji' => '🕌', 'bg' => 'bg-[#ccffe8]', 'desc' => 'Menumbuhkan sikap kedisiplinan santri dalam menjalankan ajaran agama Islam dengan membentuk lingkungan yang religius.'],
                ['number' => '04', 'emoji' => '🌱', 'bg' => 'bg-[#fdf4e8]', 'desc' => 'Mengembangkan potensi santri dengan mengadakan kegiatan-kegiatan islami yang berisi pelatihan dan bimbingan berdasarkan potensi masing-masing.'],
            ] as $i => $misi)
            <div data-aos="fade-left" data-aos-delay="{{ $i * 100 }}"
                 class="card-hover bg-white border-2 border-[#262626] flex items-start gap-[16px] md:gap-[20px] p-[24px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $misi['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] rounded-[12px] text-[24px] shrink-0">
                    {{ $misi['emoji'] }}
                </div>
                <div class="flex flex-col gap-[6px] flex-1">
                    <span class="font-['Raleway'] font-extrabold text-[#e0e0e0] text-[28px] leading-none select-none">{{ $misi['number'] }}</span>
                    <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[17px] leading-[1.6]">
                        {{ $misi['desc'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>
