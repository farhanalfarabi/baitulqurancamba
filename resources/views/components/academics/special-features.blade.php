{{-- Special Features Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Features</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Special Features</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Our kinder garden school provides a nurturing and stimulating environment, fostering a love for learning that lasts a lifetime. Join us as we embark on an exciting educational journey together!
        </p>
    </div>

    {{-- Features Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'emoji' => '🎨',
                'title' => 'Thematic Learning',
                'desc'  => 'Our curriculum is organized around engaging themes that connect different subjects, helping children understand the world in a holistic and meaningful way.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'emoji' => '🔬',
                'title' => 'STEAM Education',
                'desc'  => 'We offer innovative STEAM (Science, Technology, Engineering, Arts, and Mathematics) programs that promote hands-on exploration, critical thinking, and problem-solving skills.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'emoji' => '🌍',
                'title' => 'Language Immersion',
                'desc'  => 'Our language immersion program introduces children to multiple languages from an early age, building communication skills and cultural appreciation.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'emoji' => '🖌️',
                'title' => 'Art and Creativity',
                'desc'  => 'Art is celebrated at Little Learners Academy. Our art-focused activities encourage self-expression, creativity, and the appreciation of various art forms.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'emoji' => '🌿',
                'title' => 'Outdoor Education',
                'desc'  => 'Our expansive outdoor learning spaces provide a stimulating environment for children to explore nature, fostering a connection with the environment.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'emoji' => '🎲',
                'title' => 'Play-Based Learning',
                'desc'  => 'Play is an integral part of early childhood education. Our play-based approach enhances social skills, emotional development, and imaginative thinking.',
                'bg'    => 'bg-[#fde8e8]',
            ],
        ] as $feature)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $feature['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] md:p-[16px] rounded-[12px] w-fit text-[28px] md:text-[32px]">
                {{ $feature['emoji'] }}
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $feature['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
