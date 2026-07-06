{{-- Fee Structure Section --}}
<section id="fee-structure" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Fee Structure</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Transparent Fee Structure</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Our fee structure is transparent, and we strive to keep our fees competitive within the education sector. The fees vary based on the program, age group, and any additional services chosen.
        </p>
    </div>

    {{-- Program Fee Cards --}}
    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-stretch w-full">
        @foreach([
            [
                'program'      => 'Pre-Nursery',
                'age'          => '2 – 3 Years',
                'tuition'      => '$500',
                'registration' => '$150',
                'activity'     => '$75',
                'bg'           => 'bg-[#ffdecc]',
                'featured'     => false,
            ],
            [
                'program'      => 'Pre-Kindergarten',
                'age'          => '3 – 4 Years',
                'tuition'      => '$650',
                'registration' => '$150',
                'activity'     => '$100',
                'bg'           => 'bg-[#ff8d4d]',
                'featured'     => true,
            ],
            [
                'program'      => 'Kindergarten',
                'age'          => '4 – 5 Years',
                'tuition'      => '$800',
                'registration' => '$150',
                'activity'     => '$125',
                'bg'           => 'bg-[#cce8ff]',
                'featured'     => false,
            ],
        ] as $plan)
        <div class="{{ $plan['featured'] ? 'bg-[#ffefe5]' : 'bg-white' }} border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626] {{ $plan['featured'] ? 'scale-[1.02] md:scale-105' : '' }}">
            {{-- Header --}}
            <div class="{{ $plan['bg'] }} border-2 border-[#262626] flex flex-col gap-[8px] items-center justify-center p-[20px] rounded-[12px] text-center">
                <p class="font-['Raleway'] font-bold text-[#262626] text-[22px] md:text-[26px] leading-[1.2]">{{ $plan['program'] }}</p>
                <span class="bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] md:text-[15px] px-[12px] py-[4px] rounded-[6px]">{{ $plan['age'] }}</span>
            </div>

            {{-- Fee Breakdown --}}
            <div class="flex flex-col gap-[14px] md:gap-[16px] flex-1">
                @foreach([
                    ['label' => 'Annual Tuition',   'value' => $plan['tuition']],
                    ['label' => 'Registration Fee',  'value' => $plan['registration']],
                    ['label' => 'Activity Fee',      'value' => $plan['activity']],
                ] as $fee)
                <div class="flex items-center justify-between gap-[10px]">
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">{{ $fee['label'] }}</p>
                    <p class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $fee['value'] }} <span class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px]">/yr</span></p>
                </div>
                <hr class="border-[#e5e5e5] border-t last:hidden">
                @endforeach
            </div>

            {{-- CTA --}}
            <a href="#" class="{{ $plan['featured'] ? 'bg-[#ff8d4d]' : 'bg-white' }} border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[15px] md:text-[16px] px-[24px] py-[12px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Apply for {{ $plan['program'] }}
            </a>
        </div>
        @endforeach
    </div>

    {{-- Additional Services --}}
    <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[24px] md:p-[50px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
        <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[24px] md:text-[32px] leading-[1.3]">Additional Services</h3>
        <div class="flex flex-col gap-[14px] md:gap-[16px]">
            @foreach([
                ['service' => 'Before and After-School Care', 'price' => '$120', 'period' => 'per month',    'emoji' => '🌅'],
                ['service' => 'Language Immersion Program',   'price' => '$60',  'period' => 'per semester', 'emoji' => '🌍'],
                ['service' => 'Transportation (optional)',    'price' => '$80',  'period' => 'per month',    'emoji' => '🚌'],
            ] as $service)
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-[12px] p-[16px] md:p-[20px] bg-[#fff5f0] border-2 border-[#262626] rounded-[10px]">
                <div class="flex gap-[14px] items-center">
                    <div class="bg-white border-2 border-[#262626] flex items-center justify-center p-[10px] rounded-[8px] text-[20px] shrink-0">{{ $service['emoji'] }}</div>
                    <p class="font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] leading-[1.5]">{{ $service['service'] }}</p>
                </div>
                <div class="flex items-baseline gap-[6px] shrink-0">
                    <p class="font-['Raleway'] font-bold text-[#ff8d4d] text-[22px] md:text-[26px] leading-[1.2]">{{ $service['price'] }}</p>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] leading-[1.5]">/ {{ $service['period'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
