{{-- FAQ Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">FAQ</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Frequently Asked Questions</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Find answers to common questions about Little Learners Academy's programs, admissions, and school life.
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] lg:gap-[60px] items-start w-full">
        {{-- Column 1 --}}
        <div class="flex flex-col gap-[16px] md:gap-[30px] flex-1 w-full">
            <div data-aos="fade-up" data-aos-delay="50"
                 class="bg-white border-2 border-[#262626] flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-start p-[24px] md:p-[40px] rounded-[12px] w-full shadow-[4px_4px_0px_#262626]">
                <div class="flex flex-col gap-[16px] md:gap-[24px] flex-1">
                    <p class="font-['Outfit'] font-semibold text-[#262626] text-[18px] md:text-[22px] leading-[1.5]">
                        What are the school hours at Little Learners Academy?
                    </p>
                    <hr class="border-[#262626] border-t-2 w-full">
                    <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                        Our school hours are from 8:00 AM to 3:00 PM, Monday to Friday. We also offer extended care options for parents who need early drop-off or late pick-up.
                    </p>
                </div>
                <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0 self-start">
                    <svg class="size-[24px]" viewBox="0 0 24 24" fill="none"><path d="M5 12H19M12 5L19 12L12 19" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>

            @foreach([
                ['q' => 'Is there a uniform policy for students?', 'delay' => 100],
                ['q' => 'What extracurricular activities are available?', 'delay' => 150],
                ['q' => 'How do you handle allergies and dietary restrictions?', 'delay' => 200],
            ] as $item)
            <div data-aos="fade-up" data-aos-delay="{{ $item['delay'] }}"
                 class="card-hover bg-[#ffefe5] border-2 border-[#262626] flex gap-[20px] md:gap-[30px] items-center px-[24px] md:px-[40px] py-[24px] md:py-[34px] rounded-[12px] w-full">
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[22px] leading-[1.5] flex-1">{{ $item['q'] }}</p>
                <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0">
                    <svg class="size-[20px] md:size-[24px]" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Column 2 --}}
        <div class="flex flex-col gap-[16px] md:gap-[30px] flex-1 w-full">
            @foreach([
                ['q' => 'What is the teacher-to-student ratio?', 'delay' => 50],
                ['q' => 'How do you support children with special needs?', 'delay' => 100],
                ['q' => 'What is the admission process?', 'delay' => 150],
                ['q' => 'How do you communicate with parents?', 'delay' => 200],
            ] as $item)
            <div data-aos="fade-up" data-aos-delay="{{ $item['delay'] }}"
                 class="card-hover bg-[#ffefe5] border-2 border-[#262626] flex gap-[20px] md:gap-[30px] items-center px-[24px] md:px-[40px] py-[24px] md:py-[34px] rounded-[12px] w-full">
                <p class="font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[22px] leading-[1.5] flex-1">{{ $item['q'] }}</p>
                <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0">
                    <svg class="size-[20px] md:size-[24px]" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
