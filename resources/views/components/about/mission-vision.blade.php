{{-- Mission & Vision Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Mission & Visions</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Mission & Visions</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            We are here to provide a nurturing and inclusive environment where young minds can thrive, fostering a love for learning and personal growth.
        </p>
    </div>

    {{-- Mission + Vision Cards --}}
    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] w-full">
        {{-- Mission --}}
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[30px] md:p-[50px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <div class="bg-[#ffdecc] border-2 border-[#262626] flex items-center justify-center p-[16px] rounded-[12px] w-fit text-[32px]">
                🎯
            </div>
            <div class="flex flex-col gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[24px] md:text-[28px] leading-[1.3]">Our Mission</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                    At Little Learners Academy, our mission is to inspire a passion for learning and empower young minds to become confident, compassionate, and creative individuals. We strive to create a safe and inclusive space where children thrive academically, socially, and emotionally, setting the stage for a successful educational journey.
                </p>
            </div>
        </div>

        {{-- Vision --}}
        <div class="bg-[#ffefe5] border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[30px] md:p-[50px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <div class="bg-[#cce8ff] border-2 border-[#262626] flex items-center justify-center p-[16px] rounded-[12px] w-fit text-[32px]">
                🔭
            </div>
            <div class="flex flex-col gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[24px] md:text-[28px] leading-[1.3]">Our Vision</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                    Our vision is to be a beacon of educational excellence, where children are encouraged to explore, discover, and express their unique talents. We aim to foster a generation of lifelong learners equipped with critical thinking, empathy, and a deep appreciation for diversity.
                </p>
            </div>
        </div>
    </div>

    {{-- Values Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-[20px] w-full">
        @foreach([
            ['emoji' => '❤️',  'title' => 'Respect',     'desc' => 'We cultivate a culture of respect, empathy, and kindness in every interaction.'],
            ['emoji' => '🌟', 'title' => 'Excellence',   'desc' => 'We pursue the highest standards in education and personal development.'],
            ['emoji' => '🤝', 'title' => 'Community',    'desc' => 'We build a strong, inclusive community of learners, families, and educators.'],
            ['emoji' => '🌱', 'title' => 'Growth',       'desc' => 'We nurture every child\'s potential and celebrate each milestone on their journey.'],
        ] as $val)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[16px] p-[24px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="text-[28px]">{{ $val['emoji'] }}</div>
            <h4 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[22px] leading-[1.3]">{{ $val['title'] }}</h4>
            <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[16px] leading-[1.5]">{{ $val['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>
