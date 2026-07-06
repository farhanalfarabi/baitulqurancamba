{{-- Academics / Programs Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Programs</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Academics</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Program pendidikan kami dirancang untuk membentuk generasi yang berilmu, berakhlak mulia, dan hafal Al-Qur'an.
        </p>
    </div>

    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-stretch w-full">
        @foreach([
            ['emoji' => '📚', 'level' => 'SMP',     'age' => 'Kelas 7–9',  'desc' => 'Pendidikan menengah pertama berbasis pesantren dengan kurikulum nasional yang dipadukan dengan pendidikan agama dan tahfizh Al-Qur\'an.', 'bg' => 'bg-[#ffdecc]'],
            ['emoji' => '🎓', 'level' => 'SMA',     'age' => 'Kelas 10–12', 'desc' => 'Pendidikan menengah atas dengan program unggulan yang mempersiapkan santri untuk perguruan tinggi dan kehidupan bermasyarakat.',        'bg' => 'bg-[#cce8ff]'],
            ['emoji' => '🕌', 'level' => 'Tahfidz', 'age' => 'Semua Jenjang', 'desc' => 'Program menghafal Al-Qur\'an 30 juz dengan metode yang terstruktur, dibimbing oleh para ustadz dan ustadzah berpengalaman.',         'bg' => 'bg-[#ccffe8]'],
        ] as $i => $program)
        <div data-aos="fade-up" data-aos-delay="{{ $i * 120 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[30px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <div class="{{ $program['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[16px] md:p-[20px] rounded-[12px] w-fit text-[32px] md:text-[40px]">
                {{ $program['emoji'] }}
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <div class="flex items-center justify-between gap-[10px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[28px] leading-[1.3]">{{ $program['level'] }}</h3>
                    <span class="bg-[#fff5f0] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] md:text-[16px] px-[10px] md:px-[12px] py-[4px] md:py-[6px] rounded-[6px] shrink-0">{{ $program['age'] }}</span>
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[16px] md:text-[20px] leading-[1.5]">{{ $program['desc'] }}</p>
            </div>
            <a href="/academics" class="btn-press bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[24px] md:px-[30px] py-[12px] md:py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center mt-auto">
                Learn More
            </a>
        </div>
        @endforeach
    </div>
</section>
