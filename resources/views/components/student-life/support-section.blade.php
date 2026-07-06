{{-- Student Support Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Achievements</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Student Support</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            At Little Learners Academy, we are committed to providing a supportive and nurturing environment that meets the unique needs of each student.
        </p>
    </div>

    {{-- Support Cards + CTA --}}
    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] w-full">
        {{-- Support Cards --}}
        <div class="flex flex-col gap-[20px] md:gap-[24px] flex-1">
            @foreach([
                [
                    'emoji' => '💬',
                    'title' => 'Counseling Services',
                    'desc'  => 'Professional counselors offer guidance and support to students, addressing their emotional and social well-being in a safe and confidential setting.',
                    'bg'    => 'bg-[#ffdecc]',
                ],
                [
                    'emoji' => '📚',
                    'title' => 'Learning Support',
                    'desc'  => 'Our educators provide additional assistance to students who may require extra support in their academic journey, ensuring no child is left behind.',
                    'bg'    => 'bg-[#cce8ff]',
                ],
                [
                    'emoji' => '🤝',
                    'title' => 'Parent-Teacher Collaboration',
                    'desc'  => "We foster a strong partnership with parents to ensure seamless communication and mutual support in a child's development.",
                    'bg'    => 'bg-[#ccffe8]',
                ],
            ] as $support)
            <div class="bg-white border-2 border-[#262626] flex gap-[16px] md:gap-[24px] items-start p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $support['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] md:p-[14px] rounded-[12px] text-[24px] md:text-[28px] shrink-0">
                    {{ $support['emoji'] }}
                </div>
                <div class="flex flex-col gap-[8px] md:gap-[10px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $support['title'] }}</h3>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $support['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- CTA Card --}}
        <div class="bg-[#ffefe5] border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[50px] rounded-[12px] lg:w-[400px] xl:w-[480px] shadow-[4px_4px_0px_#262626] justify-center">
            <div class="text-[56px] md:text-[72px] text-center">🌟</div>
            <div class="flex flex-col gap-[14px] text-center">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[26px] md:text-[32px] leading-[1.3]">Every Child Thrives Here</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[18px] leading-[1.5]">
                    Our dedicated team works tirelessly to ensure every student feels seen, supported, and ready to reach their full potential.
                </p>
            </div>
            <div class="flex flex-col gap-[12px]">
                @foreach(['Dedicated support staff', 'Regular progress check-ins', 'Safe and inclusive environment', 'Open-door parent policy'] as $item)
                <div class="flex gap-[10px] items-center">
                    <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center size-[26px] rounded-[6px] shrink-0">
                        <svg class="size-[12px]" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] md:text-[16px] leading-[1.5]">{{ $item }}</p>
                </div>
                @endforeach
            </div>
            <a href="/admissions" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[15px] md:text-[16px] px-[24px] py-[12px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Enroll Your Child
            </a>
        </div>
    </div>
</section>
