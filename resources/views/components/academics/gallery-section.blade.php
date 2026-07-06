{{-- Rooms Gallery Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Our Gallery</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Our Rooms Gallery</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Step into our Gallery and immerse yourself in a visual journey of cherished moments and unforgettable experiences at our kindergarten school.
        </p>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-[10px] md:gap-[14px] items-center w-full" x-data="{ activeTab: 'classroom' }">
        @foreach([
            ['id' => 'classroom',    'label' => 'Classrooms'],
            ['id' => 'library',      'label' => 'Library'],
            ['id' => 'science',      'label' => 'Science Lab'],
            ['id' => 'computer',     'label' => 'Computer Lab'],
            ['id' => 'garden',       'label' => 'Garden & Nature'],
        ] as $tab)
        <button
            @click="activeTab = '{{ $tab['id'] }}'"
            :class="activeTab === '{{ $tab['id'] }}' ? 'bg-[#ff8d4d] border-[#262626]' : 'bg-white border-[#262626] hover:bg-[#ffefe5]'"
            class="border-2 font-['Outfit'] font-medium text-[#262626] text-[14px] md:text-[16px] px-[16px] md:px-[24px] py-[10px] md:py-[12px] rounded-[8px] transition-colors">
            {{ $tab['label'] }}
        </button>
        @endforeach

        {{-- Classroom --}}
        <div x-show="activeTab === 'classroom'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @for($i = 1; $i <= 6; $i++)
                    <div class="bg-[#ffdecc] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('images/classroom-' . $i . '.png') }}" alt="Classroom {{ $i }}" class="w-full h-full object-cover">
                    </div>
                    @endfor
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Our well-equipped classrooms are designed to provide a nurturing and stimulating learning environment. Each classroom is thoughtfully arranged to inspire creativity, curiosity, and engagement.
                </p>
            </div>
        </div>

        {{-- Library --}}
        <div x-show="activeTab === 'library'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @for($i = 1; $i <= 6; $i++)
                    <div class="bg-[#cce8ff] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('images/library-' . $i . '.png') }}" alt="Library {{ $i }}" class="w-full h-full object-cover">
                    </div>
                    @endfor
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Our expansive library is a treasure trove of books, fostering a love for reading and supporting students' literacy development.
                </p>
            </div>
        </div>

        {{-- Science Lab --}}
        <div x-show="activeTab === 'science'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @for($i = 1; $i <= 6; $i++)
                    <div class="bg-[#ccffe8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('images/science-' . $i . '.png') }}" alt="Science Lab {{ $i }}" class="w-full h-full object-cover">
                    </div>
                    @endfor
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Our hands-on science lab allows students to conduct experiments and explore scientific concepts in a fun and interactive way.
                </p>
            </div>
        </div>

        {{-- Computer Lab --}}
        <div x-show="activeTab === 'computer'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @for($i = 1; $i <= 6; $i++)
                    <div class="bg-[#fdf4e8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('images/computer-' . $i . '.png') }}" alt="Computer Lab {{ $i }}" class="w-full h-full object-cover">
                    </div>
                    @endfor
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Equipped with age-appropriate technology, the computer lab enhances students' digital literacy and computational skills.
                </p>
            </div>
        </div>

        {{-- Garden --}}
        <div x-show="activeTab === 'garden'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @for($i = 1; $i <= 6; $i++)
                    <div class="bg-[#ccffe8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('images/garden-' . $i . '.png') }}" alt="Garden {{ $i }}" class="w-full h-full object-cover">
                    </div>
                    @endfor
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Our garden and nature area offer an opportunity for children to connect with nature and learn about plants and the environment.
                </p>
            </div>
        </div>
    </div>
</section>
