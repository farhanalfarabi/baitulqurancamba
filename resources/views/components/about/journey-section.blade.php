{{-- Our Progressive Journey / Timeline Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Progressive Journey</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our History</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Founded with a passion for early education in 2005, our kindergarten school boasts a rich history of empowering young learners to reach their potential through innovative teaching methods and a supportive learning environment.
        </p>
    </div>

    {{-- Timeline Items --}}
    <div class="flex flex-col gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'year'  => '2005–2010',
                'title' => 'Inception and Growth',
                'desc'  => 'Established in 2005, our kindergarten school began its journey with a vision to provide a nurturing space for young minds to explore, learn, and grow. Over the next five years, we witnessed significant growth.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'year'  => '2011–2015',
                'title' => 'Expansion and Recognition',
                'desc'  => 'These years marked as a period of expansion and recognition for our school. As we extended our facilities and enhanced our curriculum, we received accolades for our commitment to quality education and innovative teaching methodologies.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'year'  => '2016–2020',
                'title' => 'Innovation and Technology',
                'desc'  => 'Innovation became the driving force behind our kindergarten\'s progress from 2016 to 2020. Embracing the latest educational technologies, we crafted engaging and interactive learning experiences for our students.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'year'  => '2021–2023',
                'title' => 'Resilience and Future Horizons',
                'desc'  => 'Adapting to new challenges, we remained committed to our mission of providing an exceptional early education. Looking ahead with optimism, we envision a future filled with boundless possibilities as we continue shaping the leaders and thinkers of tomorrow.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
        ] as $i => $item)
        <div class="flex flex-col md:flex-row gap-[20px] md:gap-[40px] items-start w-full">
            {{-- Year badge --}}
            <div class="{{ $item['bg'] }} border-2 border-[#262626] flex items-center justify-center px-[24px] py-[16px] rounded-[12px] shrink-0 shadow-[4px_4px_0px_#262626] min-w-[140px] md:min-w-[180px]">
                <p class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[28px] leading-[1.2] text-center">{{ $item['year'] }}</p>
            </div>
            {{-- Content --}}
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[12px] p-[24px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[28px] leading-[1.3]">{{ $item['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">{{ $item['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
