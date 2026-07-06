{{-- Admissions Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col lg:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Text Content --}}
        <div class="w-full lg:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Admissions</p>
            </div>
            <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[64px] leading-[1.2]">
                Join Our Family of Young Learners
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                At Little Learners Academy, we welcome you to embark on an exciting educational journey for your child. Our admission process is designed to be transparent, straightforward, and inclusive. Here's a step-by-step guide to joining our school.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full lg:w-auto">
                <a href="#admission-process" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Start Application
                </a>
                <a href="#fee-structure" class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    View Fee Structure
                </a>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="w-full lg:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px]">
            @foreach([
                ['emoji' => '📋', 'title' => 'Simple Process',    'desc' => 'Transparent and straightforward steps to join our school.',  'bg' => 'bg-[#ffdecc]'],
                ['emoji' => '🎓', 'title' => 'Quality Education',  'desc' => 'Award-winning programs for ages 2–5 years.',                 'bg' => 'bg-[#cce8ff]'],
                ['emoji' => '👨‍👩‍👧', 'title' => 'Family Welcome',  'desc' => 'We treat every family as part of our community.',           'bg' => 'bg-[#ccffe8]'],
                ['emoji' => '💰', 'title' => 'Fair Fees',          'desc' => 'Competitive and transparent fee structure.',                  'bg' => 'bg-[#fdf4e8]'],
            ] as $card)
            <div class="{{ $card['bg'] }} border-2 border-[#262626] flex flex-col gap-[14px] p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="text-[28px] md:text-[36px]">{{ $card['emoji'] }}</div>
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[16px] md:text-[20px] leading-[1.3]">{{ $card['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px] md:text-[15px] leading-[1.5]">{{ $card['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
