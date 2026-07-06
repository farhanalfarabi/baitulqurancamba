{{-- Extracurricular Activities Section --}}
<section id="activities" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Features</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Extracurricular Activities</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            At Little Learners Academy, we believe in nurturing well-rounded individuals. Our extracurricular activities offer a diverse range of experiences that complement our academic curriculum and encourage students to explore their interests and passions.
        </p>
    </div>

    {{-- Activity Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'emoji' => '⚽',
                'title' => 'Sports and Athletics',
                'desc'  => 'Students can participate in various sports, from soccer and basketball to gymnastics and yoga. Sports help promote teamwork, physical fitness, and a sense of discipline.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'emoji' => '🎨',
                'title' => 'Art and Creativity',
                'desc'  => 'Our art classes and creative workshops provide a platform for students to express their creativity through painting, drawing, and other artistic forms.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'emoji' => '🎵',
                'title' => 'Music and Performing Arts',
                'desc'  => 'Students can discover their musical talents through singing, playing musical instruments, and participating in drama and theater performances.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'emoji' => '🌍',
                'title' => 'Language Clubs',
                'desc'  => 'Language clubs offer an opportunity for students to immerse themselves in different languages and cultures, fostering global awareness and communication skills.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'emoji' => '🔬',
                'title' => 'Science Club',
                'desc'  => 'Our science club inspires curiosity through hands-on experiments, encouraging young minds to explore and understand the natural world around them.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'emoji' => '👨‍🍳',
                'title' => 'Cooking and Culinary Arts',
                'desc'  => 'The culinary arts program teaches children about nutrition, teamwork, and creativity while having fun preparing simple and delicious recipes.',
                'bg'    => 'bg-[#fde8e8]',
            ],
        ] as $activity)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $activity['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] md:p-[16px] rounded-[12px] w-fit text-[28px] md:text-[32px]">
                {{ $activity['emoji'] }}
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $activity['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">{{ $activity['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
