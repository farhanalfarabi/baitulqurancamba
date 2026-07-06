{{-- What Students Learn Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Features</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">What Students Learn</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            At Little Learners Academy, we strive to cultivate a love for learning and equip children with essential skills for their future success. Our academic programs cover a wide range of subjects, allowing students to develop a strong foundation and discover their interests.
        </p>
    </div>

    {{-- Subjects with Tabs-style layout --}}
    <div class="flex flex-col lg:flex-row gap-[30px] md:gap-[40px] w-full">
        {{-- Subject Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px] md:gap-[20px] flex-1">
            @foreach([
                ['emoji' => '📚', 'title' => 'Language Arts',      'desc' => 'Reading, writing, storytelling, and communication skills.',                           'bg' => 'bg-[#ffdecc]'],
                ['emoji' => '🔢', 'title' => 'Mathematics',        'desc' => 'Number sense, basic operations, problem-solving, and logic.',                        'bg' => 'bg-[#cce8ff]'],
                ['emoji' => '🔭', 'title' => 'Science',            'desc' => 'Exploring the natural world through hands-on experiments and investigations.',        'bg' => 'bg-[#ccffe8]'],
                ['emoji' => '🌏', 'title' => 'Social Studies',     'desc' => 'Cultivating an understanding of diverse cultures and communities.',                   'bg' => 'bg-[#fdf4e8]'],
                ['emoji' => '✂️', 'title' => 'Arts and Crafts',   'desc' => 'Encouraging creativity through various art forms and crafts.',                       'bg' => 'bg-[#f4e8fd]'],
                ['emoji' => '⚽', 'title' => 'Physical Education', 'desc' => 'Promoting physical fitness, coordination, and teamwork.',                            'bg' => 'bg-[#fde8e8]'],
            ] as $subject)
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[14px] md:gap-[16px] p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $subject['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] rounded-[10px] w-fit text-[24px] md:text-[28px]">
                    {{ $subject['emoji'] }}
                </div>
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $subject['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $subject['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Featured Program Card --}}
        <div class="bg-[#ffefe5] border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[50px] rounded-[12px] lg:w-[420px] xl:w-[500px] shadow-[4px_4px_0px_#262626]">
            <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center p-[20px] rounded-[12px] text-[48px] w-fit">
                🎓
            </div>
            <div class="flex flex-col gap-[16px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[28px] md:text-[34px] leading-[1.3]">Holistic Curriculum</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5]">
                    Our curriculum integrates academics, arts, physical education, and social-emotional learning for a well-rounded educational experience that prepares every child for lifelong success.
                </p>
            </div>
            <div class="flex flex-col gap-[12px]">
                @foreach(['Personalized Learning Paths', 'Regular Progress Assessments', 'Parent Communication Reports', 'Extracurricular Integration'] as $item)
                <div class="flex gap-[12px] items-center">
                    <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center size-[28px] rounded-[6px] shrink-0">
                        <svg class="size-[14px]" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[16px] leading-[1.5]">{{ $item }}</p>
                </div>
                @endforeach
            </div>
            <a href="#" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Download Curriculum
            </a>
        </div>
    </div>
</section>
