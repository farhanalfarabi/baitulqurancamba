{{-- Admission Process Steps Section --}}
<section id="admission-process" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Admission Process</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">How to Apply</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Embark on a remarkable educational journey with us! Our Admission and Enrollment process is the gateway to providing your child with an exceptional learning experience at our kindergarten school.
        </p>
    </div>

    {{-- Steps --}}
    <div class="flex flex-col gap-[20px] md:gap-[24px] w-full">
        @foreach([
            [
                'step'  => '01',
                'title' => 'Inquiry Form',
                'desc'  => 'Submit an inquiry form through our website or contact our admissions office to express your interest in Little Learners Academy.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'step'  => '02',
                'title' => 'School Tour',
                'desc'  => 'Schedule a personalized school tour to explore our campus, meet our staff, and gain insights into our nurturing learning environment.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'step'  => '03',
                'title' => 'Application Form',
                'desc'  => "Complete the application form and provide the required documents, including your child's birth certificate, medical records, and any previous academic records (if applicable).",
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'step'  => '04',
                'title' => 'Parent Interview',
                'desc'  => "We value parent engagement, and a meeting with our admissions team allows us to understand your child's needs and ensure Little Learners Academy aligns with your family's expectations.",
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'step'  => '05',
                'title' => 'Student Assessment',
                'desc'  => 'For certain age groups, a student assessment may be conducted to understand their developmental progress and ensure the best placement.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'step'  => '06',
                'title' => 'Acceptance Letter',
                'desc'  => 'Once the admission process is complete, you will receive an official acceptance letter from Little Learners Academy.',
                'bg'    => 'bg-[#fde8e8]',
            ],
        ] as $i => $step)
        <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-start w-full">
            {{-- Step Number --}}
            <div class="{{ $step['bg'] }} border-2 border-[#262626] flex items-center justify-center rounded-[12px] size-[60px] md:size-[80px] shrink-0 shadow-[4px_4px_0px_#262626]">
                <p class="font-['Raleway'] font-bold text-[#262626] text-[20px] md:text-[28px] leading-none">{{ $step['step'] }}</p>
            </div>
            {{-- Content --}}
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[10px] md:gap-[14px] p-[20px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[26px] leading-[1.3]">{{ $step['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[20px] leading-[1.5]">{{ $step['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- CTA --}}
    <div class="bg-[#ffefe5] border-2 border-[#262626] flex flex-col md:flex-row items-center justify-between gap-[24px] p-[30px] md:p-[50px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
        <div class="flex flex-col gap-[10px]">
            <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[24px] md:text-[32px] leading-[1.3] text-center md:text-left">Ready to Apply?</h3>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5] text-center md:text-left">Start your child's journey at Little Learners Academy today.</p>
        </div>
        <a href="#" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[40px] py-[16px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center whitespace-nowrap hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all shrink-0">
            Apply Now
        </a>
    </div>
</section>
