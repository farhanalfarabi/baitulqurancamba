{{-- Events & Celebrations Section --}}
<section id="events" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Features</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Events & Celebrations</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            At Little Learners Academy, we celebrate every milestone and create cherished memories for our students. Throughout the year, we host a variety of events and celebrations that bring the entire school community together.
        </p>
    </div>

    {{-- Events Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'emoji' => '🏆',
                'title' => 'Annual Sports Day',
                'desc'  => 'A fun-filled day of friendly competition where students showcase their athletic abilities, teamwork, and school spirit.',
                'bg'    => 'bg-[#ffdecc]',
                'date'  => 'Every March',
            ],
            [
                'emoji' => '🎭',
                'title' => 'Cultural Festivals',
                'desc'  => 'Celebrations of diverse cultural festivals, promoting cultural exchange and appreciation across our school community.',
                'bg'    => 'bg-[#cce8ff]',
                'date'  => 'Throughout Year',
            ],
            [
                'emoji' => '🖼️',
                'title' => 'Art Exhibitions',
                'desc'  => 'Students display their creative works in our annual art exhibition, celebrating individual expression and artistic growth.',
                'bg'    => 'bg-[#ccffe8]',
                'date'  => 'Every May',
            ],
            [
                'emoji' => '🔭',
                'title' => 'Science Fair',
                'desc'  => 'Young scientists present their experiments and discoveries, fostering curiosity and a love for scientific inquiry.',
                'bg'    => 'bg-[#fdf4e8]',
                'date'  => 'Every September',
            ],
            [
                'emoji' => '🌏',
                'title' => 'International Day',
                'desc'  => 'A vibrant celebration of our diverse community, embracing cultures from around the world with food, music, and performances.',
                'bg'    => 'bg-[#f4e8fd]',
                'date'  => 'Every November',
            ],
            [
                'emoji' => '🎓',
                'title' => 'Graduation Ceremony',
                'desc'  => 'A significant milestone as our Kindergarten students prepare to embark on their next academic journey with pride and confidence.',
                'bg'    => 'bg-[#fde8e8]',
                'date'  => 'Every June',
            ],
        ] as $event)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="flex items-start justify-between gap-[10px]">
                <div class="{{ $event['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] rounded-[12px] text-[28px] md:text-[32px] shrink-0">
                    {{ $event['emoji'] }}
                </div>
                <span class="bg-[#fff5f0] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[12px] md:text-[13px] px-[10px] py-[4px] rounded-[6px] whitespace-nowrap self-start">{{ $event['date'] }}</span>
            </div>
            <div class="flex flex-col gap-[10px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $event['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $event['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
