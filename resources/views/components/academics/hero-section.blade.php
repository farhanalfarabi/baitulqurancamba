{{-- Academics Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col md:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Text Content --}}
        <div class="w-full md:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Program Akademik</p>
            </div>
            <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[64px] leading-[1.2]">
                Pendidikan Formal <span class="text-[#ff8d4d]">Berkualitas & Bersertifikat</span>
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.6]">
                Pondok Pesantren Tahfizh Baitul Qur'an Camba menyelenggarakan pendidikan formal yang sah secara hukum dan terjamin legalitasnya, dengan kewenangan penuh untuk menerbitkan ijazah resmi setara SMP dan SMA.
            </p>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.6]">
                Kualitas ini ditopang oleh tenaga pendidik yang sangat mumpuni — perpaduan asatiz dan ustazaat ahli syariah dan tahfizh yang bersanad (lulusan IAI Stiba dan Pesantren Da'i Ar-Rahman Qur'anic College Bogor) dengan pendidik profesional umum lulusan UNM, UMI, dan UPRI. Komposisi ini menjamin santri menerima kurikulum holistik yang memadukan keunggulan ilmu agama, tahfizh, dan pengetahuan umum.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full md:w-auto">
                <a href="/admissions" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Daftar Sekarang
                </a>
                <a href="/contact" class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Hubungi Kami
                </a>
            </div>
        </div>

        {{-- Image Grid --}}
        <div class="w-full md:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px]">
            @foreach([
                ['bg' => 'bg-[#ffdecc]', 'src' => 'build/assets/pondok/kelas.jpg',               'alt' => 'Suasana Kelas'],
                ['bg' => 'bg-[#cce8ff]', 'src' => 'build/assets/pondok/taklim-kitab-kuning.jpg', 'alt' => 'Taklim Kitab Kuning'],
                ['bg' => 'bg-[#ccffe8]', 'src' => 'build/assets/pondok/halaqah-tahfidz-2.jpg',   'alt' => 'Halaqah Tahfidz'],
                ['bg' => 'bg-[#fdf4e8]', 'src' => 'build/assets/pondok/suasana-kelas-2.jpg',     'alt' => 'Suasana Belajar'],
            ] as $img)
            <div class="{{ $img['bg'] }} border-2 border-[#262626] rounded-[12px] overflow-hidden h-[160px] md:h-[220px] xl:h-[260px]">
                <img src="{{ asset($img['src']) }}" alt="{{ $img['alt'] }}" class="w-full h-full object-cover">
            </div>
            @endforeach
        </div>
    </div>
</section>
