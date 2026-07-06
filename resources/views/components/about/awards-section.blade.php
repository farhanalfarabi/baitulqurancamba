{{-- Awards & Recognitions Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Achievements</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Awards and Recognitions</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            Little Learners Academy takes pride in our commitment to delivering high-quality education and outstanding student experiences. We are honored to have received various awards and recognitions for our dedication to early childhood education.
        </p>
    </div>

    {{-- Award Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            ['emoji' => '🏆', 'title' => 'Best Kindergarten School',        'year' => '2023', 'org' => 'National Education Board',        'bg' => 'bg-[#ffdecc]'],
            ['emoji' => '🥇', 'title' => 'Excellence in Early Education',   'year' => '2022', 'org' => 'State Education Department',      'bg' => 'bg-[#cce8ff]'],
            ['emoji' => '⭐', 'title' => 'Top-Rated Learning Environment',  'year' => '2022', 'org' => 'Parents Choice Association',      'bg' => 'bg-[#ccffe8]'],
            ['emoji' => '🎖️', 'title' => 'Innovation in Teaching Award',   'year' => '2021', 'org' => 'EdTech Innovation Council',       'bg' => 'bg-[#fdf4e8]'],
            ['emoji' => '🌟', 'title' => 'Community Impact Award',          'year' => '2020', 'org' => 'Local Government Body',           'bg' => 'bg-[#f4e8fd]'],
            ['emoji' => '🎗️', 'title' => 'Outstanding Curriculum Design',  'year' => '2019', 'org' => 'Curriculum Development Institute','bg' => 'bg-[#fde8e8]'],
        ] as $award)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $award['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[20px] rounded-[12px] w-fit text-[40px] md:text-[48px]">
                {{ $award['emoji'] }}
            </div>
            <div class="flex flex-col gap-[8px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $award['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#ff8d4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $award['org'] }}</p>
                <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center px-[12px] py-[4px] rounded-[6px] w-fit">
                    <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] leading-[1.5]">{{ $award['year'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
