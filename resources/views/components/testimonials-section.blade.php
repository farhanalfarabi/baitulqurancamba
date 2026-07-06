{{-- Testimonials Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-center py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Their Happy Words 🤗</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Testimonials</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Our testimonials are heartfelt reflections of the nurturing environment we provide, where children flourish both academically and emotionally.
        </p>
    </div>

    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] lg:gap-[50px] items-stretch w-full">
        @foreach([
            ['name' => 'Sarah T.',    'role' => 'Parent of a 1st Grader',   'text' => 'Little Learners Academy has been a wonderful experience for our family. The teachers are caring and dedicated, and our daughter has blossomed both academically and socially.', 'stars' => 5],
            ['name' => 'Michael P.', 'role' => 'Parent of a Kindergartner', 'text' => 'I am amazed at how much my son has grown since joining Little Learners. The engaging curriculum and supportive teachers make all the difference.',                           'stars' => 5],
            ['name' => 'Emily R.',   'role' => 'Parent of a 2nd Grader',    'text' => 'The holistic approach to education at Little Learners Academy is exactly what we were looking for. Our daughter loves going to school every day.',                              'stars' => 5],
        ] as $i => $t)
        <div data-aos="fade-up" data-aos-delay="{{ $i * 120 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <div class="flex gap-[6px]">
                @for ($s = 0; $s < $t['stars']; $s++)
                <svg class="size-[20px] md:size-[24px] text-[#ff8d4d]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                @endfor
            </div>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5] flex-1">"{{ $t['text'] }}"</p>
            <div class="flex flex-col gap-[4px]">
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[18px] md:text-[20px] leading-[1.5]">{{ $t['name'] }}</p>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[18px] leading-[1.5]">{{ $t['role'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
