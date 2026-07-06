{{-- Hero Section: responsive desktop/laptop/mobile --}}
<section class="w-full mt-8">
    <div class="flex flex-col md:flex-row gap-[40px] lg:gap-[60px] items-center w-full">

        {{-- Image Container --}}
        <div data-aos="fade-right"
             class="bg-[#ffbe99] w-full md:flex-1 h-[410px] md:h-[663px] xl:h-[785px] relative rounded-[12px] overflow-hidden border-2 border-[#262626] float-anim">
            <img
                src="{{ asset('build/assets/hero.png') }}"
                alt="Pondok Pesantren Tahfizh Baitul Qur'an Camba"
                class="absolute inset-0 w-full h-full object-cover"
            />
        </div>

        {{-- Text Content --}}
        <div data-aos="fade-left" data-aos-delay="150"
             class="w-full md:flex-1 flex flex-col gap-[24px] md:gap-[32px] xl:gap-[40px] items-center md:items-start text-center md:text-left">

            {{-- Badge --}}
            <div data-aos="fade-down" data-aos-delay="200"
                 class="border-b-2 border-[#262626] flex items-start pb-[6px] badge-pulse">
                <p class="font-['Outfit'] font-medium text-[#262626] text-[16px] leading-[1.5] whitespace-nowrap">
                    Pondok Pesantren Tahfizh
                </p>
            </div>

            {{-- Headline --}}
            <h1 class="font-['Raleway'] font-extrabold text-[#1a1a1a] text-[30px] md:text-[40px] xl:text-[64px] leading-[1.2]">
                Pondok Pesantren Tahfizh
                <span class="text-[#ff8d4d]">Baitul Qur'an Camba</span>
            </h1>

            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5]">
                Mencetak generasi berilmu, berakhlak mulia, dan siap mengabdi untuk umat.
            </p>

            {{-- CTA Buttons desktop/laptop --}}
            <div class="hidden md:flex gap-[20px] items-center flex-wrap">
                <a href="#"
                   class="btn-press bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] lg:text-[20px] px-[30px] lg:px-[40px] py-[14px] lg:py-[16px] rounded-[8px] shadow-[4px_4px_0px_#262626]">
                    Explore Programs
                </a>
                <a href="#"
                   class="btn-press bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] lg:text-[20px] px-[30px] lg:px-[40px] py-[14px] lg:py-[16px] rounded-[8px] shadow-[4px_4px_0px_#262626]">
                    Book a Tour
                </a>
            </div>

            {{-- Stats desktop --}}
            <div class="hidden md:flex gap-[30px] lg:gap-[50px] items-center flex-wrap mt-2">
                @foreach([
                    ['number' => '+7000', 'label' => 'Students Passed Out'],
                    ['number' => '+37',   'label' => 'Awards & Recognitions'],
                    ['number' => '+15',   'label' => 'Experience Educators'],
                ] as $i => $stat)
                    <div data-aos="zoom-in" data-aos-delay="{{ 300 + $i * 100 }}" class="flex flex-col gap-[4px]">
                        <p class="counter font-['Outfit'] font-extrabold text-[#262626] text-[34px] lg:text-[40px] leading-[1.2]">{{ $stat['number'] }}</p>
                        <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] lg:text-[18px] leading-[1.5]">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Mobile Stats --}}
            <div class="md:hidden bg-[#ffefe5] border-2 border-[#262626] flex flex-col gap-[20px] items-center p-[40px] rounded-[10px] shadow-[4px_4px_0px_1px_#ffbe99] w-full">
                @foreach([
                    ['number' => '+7000', 'label' => 'Students Passed Out'],
                    ['number' => '+37',   'label' => 'Awards & Recognitions'],
                    ['number' => '+15',   'label' => 'Experience Educators'],
                ] as $i => $stat)
                    <div class="flex flex-col items-center text-center w-full">
                        <p class="counter font-['Outfit'] font-extrabold text-[#262626] text-[34px] leading-[1.2] w-full">{{ $stat['number'] }}</p>
                        <p class="font-['Outfit'] font-medium text-[#262626] text-[16px] leading-[1.5] w-full">{{ $stat['label'] }}</p>
                    </div>
                    @if($i < 2)<hr class="border-[#262626] border-t-2 w-full">@endif
                @endforeach
            </div>

            {{-- Mobile CTA --}}
            <div class="md:hidden flex flex-col gap-[14px] w-full">
                <a href="#" class="btn-press bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center w-full">
                    Explore Programs
                </a>
                <a href="#" class="btn-press bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center w-full">
                    Book a Tour
                </a>
            </div>
        </div>
    </div>
</section>
