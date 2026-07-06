{{-- Features / Why Choose Us Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap text-center">Children Deserve Bright Future</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Benefits</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            With a dedicated team of experienced educators, state-of-the-art facilities, and a comprehensive curriculum, we aim to lay a strong foundation for your child's future.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            ['emoji' => '🏫', 'title' => 'Holistic Learning',    'desc' => 'Our curriculum nurtures the whole child — mind, body, and spirit — fostering curiosity and a lifelong love for learning.', 'bg' => 'bg-[#ffdecc]'],
            ['emoji' => '❤️',  'title' => 'Caring Teachers',      'desc' => 'Our experienced and passionate educators create a warm, safe space where every child feels valued, seen, and supported.',   'bg' => 'bg-[#e8f4fd]'],
            ['emoji' => '🛡️', 'title' => 'Safe Environment',     'desc' => 'We maintain a secure, clean, and stimulating campus designed to keep children safe while inspiring exploration.',             'bg' => 'bg-[#e8fdf0]'],
            ['emoji' => '🎵', 'title' => 'Enriching Activities', 'desc' => 'From arts and music to science and sports, we offer a rich range of activities that develop skills and ignite passions.',    'bg' => 'bg-[#fdf4e8]'],
            ['emoji' => '👨‍👩‍👧', 'title' => 'Parent Involvement',  'desc' => 'We foster a strong parent-school partnership to ensure seamless communication and collaboration for every student.',         'bg' => 'bg-[#f4e8fd]'],
            ['emoji' => '🎮', 'title' => 'Play-Based Learning',  'desc' => 'We believe in the power of play to foster creativity, problem-solving skills, and imagination in every child.',               'bg' => 'bg-[#fde8e8]'],
        ] as $i => $feature)
        <div data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[30px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $feature['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] md:p-[16px] rounded-[12px] w-fit text-[28px] md:text-[32px]">
                {{ $feature['emoji'] }}
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $feature['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[16px] md:text-[18px] leading-[1.5]">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
