{{-- Footer --}}
<footer class="bg-white border-2 border-[#262626] flex flex-col gap-[40px] md:gap-[50px] items-start overflow-hidden pb-[40px] pt-[60px] md:pt-[100px] px-[24px] md:px-[60px] xl:px-[113px] rounded-[12px] shadow-[6px_6px_0px_2px_#1e1e1e] w-full mt-[40px] md:mt-[50px]">

    {{-- Main Footer Content --}}
    <div class="flex flex-col lg:flex-row gap-[50px] lg:gap-[80px] items-start w-full">
        {{-- Brand Column --}}
        <div class="flex flex-col gap-[30px] md:gap-[50px] items-start w-full lg:w-[400px] xl:w-[519px]">
            <div class="flex flex-col gap-[16px] md:gap-[20px] items-start w-full">
                <div class="bg-[#ff8d4d] border-2 border-[#262626] px-[16px] py-[10px] rounded-[8px]">
                    <span class="font-['Raleway'] font-bold text-white text-[20px] md:text-[22px] leading-none">Little Learners</span>
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[16px] md:text-[20px] leading-[1.5]">
                    We believe in the power of play to foster creativity, problem-solving skills, and imagination.
                </p>
            </div>
            <div class="flex flex-col gap-[16px] md:gap-[24px] items-start w-full">
                @foreach([
                    ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',                                                                                                          'text' => 'hello@littlelearners.com'],
                    ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'text' => '+91 91813 23 2309'],
                    ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',                                                                                               'text' => 'Somewhere in the World'],
                ] as $contact)
                <div class="flex gap-[10px] items-center w-full">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0">
                        <svg class="size-[20px] md:size-[24px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $contact['icon'] }}"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[16px] md:text-[20px] leading-[1.5]">{{ $contact['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Links Grid: 2x2 on mobile/tablet, 4 columns on desktop --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-[40px] lg:gap-[50px] xl:gap-[80px] flex-1 w-full">
            @foreach([
                ['title' => 'Home',        'links' => ['About Us', 'Features', 'Our Testimonials', 'FAQ']],
                ['title' => 'Academics',   'links' => ['Pre-Nursery', 'Nursery', 'Kindergarten', 'Grade 1–5']],
                ['title' => 'Admissions',  'links' => ['Admission Process', 'Scholarships', 'School Timings', 'Apply Now']],
                ['title' => 'Contact Us',  'links' => ['Help & Support', 'Live Chat', 'How it Works', 'Safety Center']],
            ] as $col)
            <div class="flex flex-col gap-[16px] md:gap-[30px] items-start">
                <p class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $col['title'] }}</p>
                <div class="flex flex-col gap-[12px] md:gap-[20px] items-start w-full">
                    @foreach($col['links'] as $link)
                    <a href="#" class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[20px] leading-[1.5] hover:text-[#ff8d4d] transition-colors">{{ $link }}</a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Divider --}}
    <hr class="border-[#262626] border-t-2 w-full">

    {{-- Bottom Bar --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-[16px] w-full">
        <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[18px] leading-[1.5] text-center sm:text-left">
            Copyright &copy; {{ date('Y') }} Little Learners Academy. All Rights Reserved.
        </p>
        <div class="flex flex-wrap gap-[16px] md:gap-[20px] items-center justify-center">
            @foreach(['Privacy Policy', 'Terms of Service', 'Cookie Settings'] as $item)
            <a href="#" class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[18px] leading-[1.5] hover:text-[#ff8d4d] transition-colors">{{ $item }}</a>
            @endforeach
        </div>
    </div>
</footer>
