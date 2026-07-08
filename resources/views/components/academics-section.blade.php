{{-- Academics / Programs Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Program Kami</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Program Akademik</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Program pendidikan kami dirancang untuk membentuk generasi yang berilmu, berakhlak mulia, dan hafal Al-Qur'an.
        </p>
    </div>

    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-stretch w-full">
        @foreach([
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                'level' => 'SMP',
                'age'   => 'Kelas 7–9',
                'desc'  => 'Pendidikan menengah pertama berbasis pesantren dengan kurikulum nasional yang dipadukan dengan pendidikan agama dan tahfizh Al-Qur\'an.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M12 13.489V21" />',
                'level' => 'SMA',
                'age'   => 'Kelas 10–12',
                'desc'  => 'Pendidikan menengah atas dengan program unggulan yang mempersiapkan santri untuk perguruan tinggi dan kehidupan bermasyarakat.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />',
                'level' => 'Tahfidz',
                'age'   => 'Semua Jenjang',
                'desc'  => 'Program menghafal Al-Qur\'an 30 juz dengan metode yang terstruktur, dibimbing oleh para ustadz dan ustadzah berpengalaman.',
                'bg'    => 'bg-[#ccffe8]',
            ],
        ] as $i => $program)
        <div data-aos="fade-up" data-aos-delay="{{ $i * 120 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[30px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <div class="{{ $program['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[16px] md:p-[20px] rounded-[12px] w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[32px] md:size-[40px]">
                    {!! $program['icon'] !!}
                </svg>
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <div class="flex items-center justify-between gap-[10px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[28px] leading-[1.3]">{{ $program['level'] }}</h3>
                    <span class="bg-[#fff5f0] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] md:text-[16px] px-[10px] md:px-[12px] py-[4px] md:py-[6px] rounded-[6px] shrink-0">{{ $program['age'] }}</span>
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[16px] md:text-[20px] leading-[1.5]">{{ $program['desc'] }}</p>
            </div>
            <a href="/academics" class="btn-press bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[24px] md:px-[30px] py-[12px] md:py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center mt-auto">
                Lihat Detail
            </a>
        </div>
        @endforeach
    </div>
</section>
