{{-- Academics Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col md:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Text Content --}}
        <div class="w-full md:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Academics</p>
            </div>
            <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[64px] leading-[1.2]">
                Nurturing Young Minds for Success
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                Welcome to our Academics page, where we take pride in providing a comprehensive and stimulating educational experience for your child. Our kindergarten school's academic program is thoughtfully designed to foster a love for learning while building a strong foundation of essential skills and knowledge. From language arts and mathematics to science and social studies, our curriculum is carefully crafted to spark curiosity and encourage active exploration.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full md:w-auto">
                <a href="#" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Explore Programs
                </a>
                <a href="#" class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Learn More
                </a>
            </div>
        </div>

        {{-- Image Grid --}}
        <div class="w-full md:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px]">
            @foreach([
                ['bg' => 'bg-[#ffdecc]', 'alt' => 'Pre-Nursery class'],
                ['bg' => 'bg-[#cce8ff]', 'alt' => 'Nursery activities'],
                ['bg' => 'bg-[#ccffe8]', 'alt' => 'Kindergarten learning'],
                ['bg' => 'bg-[#fdf4e8]', 'alt' => 'STEAM program'],
            ] as $i => $img)
            <div class="{{ $img['bg'] }} border-2 border-[#262626] rounded-[12px] overflow-hidden h-[160px] md:h-[220px] xl:h-[260px]">
                <img src="{{ asset('images/academics-' . ($i+1) . '.png') }}" alt="{{ $img['alt'] }}" class="w-full h-full object-cover">
            </div>
            @endforeach
        </div>
    </div>
</section>
