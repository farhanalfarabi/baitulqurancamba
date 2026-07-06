{{-- Our Teachers Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Teachers</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Team</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Our teachers are passionate, experienced, and dedicated to creating a nurturing environment where every child thrives.
        </p>
    </div>

    {{-- Teacher Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'name'       => 'Ms. Maria Johnson',
                'role'       => 'Lead Teacher – Pre-Nursery',
                'degree'     => 'Bachelor\'s Degree in Early Childhood Education',
                'desc'       => 'Ms. Maria\'s warm and nurturing approach creates a safe and stimulating learning environment for our youngest students.',
                'bg'         => 'bg-[#ffdecc]',
                'emoji'      => '👩‍🏫',
            ],
            [
                'name'       => 'Mr. David Lee',
                'role'       => 'Lead Teacher – Nursery',
                'degree'     => 'Master\'s Degree in Child Psychology',
                'desc'       => 'With a deep understanding of child development, Mr. David fosters curiosity and confidence in every student.',
                'bg'         => 'bg-[#cce8ff]',
                'emoji'      => '👨‍🏫',
            ],
            [
                'name'       => 'Ms. Sarah Williams',
                'role'       => 'Lead Teacher – Kindergarten',
                'degree'     => 'Bachelor\'s Degree in Elementary Education',
                'desc'       => 'Ms. Sarah\'s innovative teaching style makes learning fun and engaging, preparing children for their academic journey ahead.',
                'bg'         => 'bg-[#ccffe8]',
                'emoji'      => '👩‍🏫',
            ],
            [
                'name'       => 'Mr. James Brown',
                'role'       => 'Physical Education Teacher',
                'degree'     => 'Bachelor\'s Degree in Physical Education',
                'desc'       => 'Mr. James promotes physical health, teamwork, and sportsmanship through fun and engaging physical activities.',
                'bg'         => 'bg-[#fdf4e8]',
                'emoji'      => '👨‍🏫',
            ],
            [
                'name'       => 'Ms. Emily Chen',
                'role'       => 'Music & Arts Teacher',
                'degree'     => 'Bachelor\'s Degree in Music Education',
                'desc'       => 'Ms. Emily inspires creativity through music and the arts, helping children discover and express their unique talents.',
                'bg'         => 'bg-[#f4e8fd]',
                'emoji'      => '👩‍🎨',
            ],
            [
                'name'       => 'Mr. William Turner',
                'role'       => 'Arts & Crafts Teacher',
                'degree'     => 'Bachelor\'s Degree in Fine Arts',
                'desc'       => 'Mr. William\'s background in fine arts brings creativity and imagination to his classroom, nurturing artistic expression.',
                'bg'         => 'bg-[#fde8e8]',
                'emoji'      => '👨‍🎨',
            ],
        ] as $teacher)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[24px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            {{-- Avatar --}}
            <div class="{{ $teacher['bg'] }} border-2 border-[#262626] flex items-center justify-center rounded-[12px] h-[120px] md:h-[160px] text-[60px] md:text-[80px]">
                {{ $teacher['emoji'] }}
            </div>
            {{-- Info --}}
            <div class="flex flex-col gap-[8px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[22px] leading-[1.3]">{{ $teacher['name'] }}</h3>
                <p class="font-['Outfit'] font-semibold text-[#ff8d4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $teacher['role'] }}</p>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px] md:text-[14px] leading-[1.5] italic">{{ $teacher['degree'] }}</p>
            </div>
            <hr class="border-[#e5e5e5] border-t">
            <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $teacher['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>
