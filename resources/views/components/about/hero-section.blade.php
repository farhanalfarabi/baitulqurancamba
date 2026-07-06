{{-- About Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col md:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Image Grid --}}
        <div class="w-full md:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px] shrink-0">
            <div class="bg-[#ffbe99] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('images/about-1.png') }}" alt="Students learning" class="w-full h-full object-cover">
            </div>
            <div class="bg-[#cce8ff] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('images/about-2.png') }}" alt="Classroom" class="w-full h-full object-cover">
            </div>
            <div class="bg-[#ccffe8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('images/about-3.png') }}" alt="Kids playing" class="w-full h-full object-cover">
            </div>
            <div class="bg-[#fdf4e8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('images/about-4.png') }}" alt="Activities" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Text Content --}}
        <div class="w-full md:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Welcome to Little Learners Academy</p>
            </div>
            <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3]">
                About Little Learners Academy
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                A leading kinder garden school dedicated to providing a nurturing and stimulating environment for young learners. With a commitment to excellence in early education, we believe in shaping curious minds and building a strong foundation for a lifelong love of learning. Our holistic approach fosters intellectual, social, emotional, and physical development, ensuring that each child reaches their full potential.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full md:w-auto">
                <a href="#" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Explore Programs
                </a>
                <a href="#" class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
