{{-- Student Life Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col lg:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Text --}}
        <div class="w-full lg:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Kehidupan Santri</p>
            </div>
            <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[64px] leading-[1.2]">
                Belajar, Berkembang, dan <span class="text-[#ff8d4d]">Berkarakter</span>
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                Kehidupan santri di Pondok Pesantren Tahfizh Baitul Qur'an Camba tidak hanya berfokus pada hafalan dan akademik — melainkan juga pada pembentukan karakter, pengembangan bakat, dan persiapan menjadi generasi dakwah yang siap mengabdi kepada umat.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full lg:w-auto">
                <a href="#aktivitas" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Lihat Aktivitas
                </a>
                <a href="#kegiatan" class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Lihat Kegiatan
                </a>
            </div>
        </div>

        {{-- Image Grid --}}
        <div class="w-full lg:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px]">
            @foreach([
                ['bg' => 'bg-[#ffdecc]', 'src' => 'images/pondok/tarbiah.jpg',      'alt' => 'Kegiatan Tarbiah'],
                ['bg' => 'bg-[#cce8ff]', 'src' => 'images/pondok/halaqah-tahfidz.jpg', 'alt' => 'Halaqah Tahfidz'],
                ['bg' => 'bg-[#ccffe8]', 'src' => 'images/pondok/eskul-futsal.jpg', 'alt' => 'Ekstrakurikuler'],
                ['bg' => 'bg-[#fdf4e8]', 'src' => 'images/pondok/leadership.jpg',  'alt' => 'Pelatihan Leadership'],
            ] as $img)
            <div class="{{ $img['bg'] }} border-2 border-[#262626] rounded-[12px] overflow-hidden h-[160px] md:h-[220px] xl:h-[260px]">
                <img src="{{ asset($img['src']) }}" alt="{{ $img['alt'] }}" class="w-full h-full object-cover">
            </div>
            @endforeach
        </div>
    </div>
</section>
