{{-- Fee Structure Section --}}
<section id="fee-structure" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Biaya Pendidikan</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Biaya Pendidikan</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Informasi biaya pendidikan di Pondok Pesantren Tahfizh Baitul Qur'an Camba. Untuk informasi lebih detail dan terkini, silakan hubungi kami langsung.
        </p>
    </div>

    {{-- Program Fee Cards --}}
    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-stretch w-full">
        @foreach([
            [
                'program'  => 'Wustha',
                'level'    => 'Setara SMP',
                'masuk'    => 'Hubungi Kami',
                'bulanan'  => 'Hubungi Kami',
                'tahunan'  => 'Hubungi Kami',
                'bg'       => 'bg-[#ffdecc]',
                'featured' => false,
            ],
            [
                'program'  => 'Ulya',
                'level'    => 'Setara SMA',
                'masuk'    => 'Hubungi Kami',
                'bulanan'  => 'Hubungi Kami',
                'tahunan'  => 'Hubungi Kami',
                'bg'       => 'bg-primary',
                'featured' => true,
            ],
            [
                'program'  => 'Tahfizh',
                'level'    => 'Semua Jenjang',
                'masuk'    => 'Hubungi Kami',
                'bulanan'  => 'Hubungi Kami',
                'tahunan'  => 'Hubungi Kami',
                'bg'       => 'bg-[#cce8ff]',
                'featured' => false,
            ],
        ] as $plan)
        @if($plan['featured'])
        <div class="flex flex-col gap-[24px] p-[30px] md:p-[40px] rounded-[12px] border-2 border-[#262626] flex-1 shadow-[4px_4px_0px_#262626] bg-primary">
            {{-- Header --}}
            <div class="flex flex-col gap-[10px]">
                <div class="bg-white border-2 border-[#262626] px-[14px] py-[6px] rounded-[6px] w-fit">
                    <span class="font-['Outfit'] font-semibold text-[#262626] text-[13px]">{{ $plan['level'] }}</span>
                </div>
                <h3 class="font-['Raleway'] font-extrabold text-white text-[32px] md:text-[40px] leading-none">{{ $plan['program'] }}</h3>
            </div>

            <hr class="border-white/40 border-t-2">

            {{-- Biaya --}}
            <div class="flex flex-col gap-[16px]">
                @foreach([
                    ['label' => 'Biaya Masuk', 'value' => $plan['masuk']],
                    ['label' => 'Biaya Bulanan', 'value' => $plan['bulanan']],
                    ['label' => 'Biaya Tahunan', 'value' => $plan['tahunan']],
                ] as $item)
                <div class="flex items-center justify-between gap-[12px]">
                    <span class="font-['Outfit'] font-medium text-white/85 text-[15px] md:text-[16px]">{{ $item['label'] }}</span>
                    <span class="font-['Outfit'] font-bold text-white text-[15px] md:text-[16px] text-right">{{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>

            <a href="/contact"
               class="bg-white text-primary border-2 border-[#262626] font-['Outfit'] font-semibold text-[16px] px-[24px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all mt-auto">
                Tanya Info Biaya
            </a>
        </div>
        @else
        <div class="flex flex-col gap-[24px] p-[30px] md:p-[40px] rounded-[12px] border-2 border-[#262626] flex-1 shadow-[4px_4px_0px_#262626] bg-white">
            {{-- Header --}}
            <div class="flex flex-col gap-[10px]">
                <div class="{{ $plan['bg'] }} border-2 border-[#262626] px-[14px] py-[6px] rounded-[6px] w-fit">
                    <span class="font-['Outfit'] font-semibold text-[#262626] text-[13px]">{{ $plan['level'] }}</span>
                </div>
                <h3 class="font-['Raleway'] font-extrabold text-[#1a1a1a] text-[32px] md:text-[40px] leading-none">{{ $plan['program'] }}</h3>
            </div>

            <hr class="border-[#e5e5e5] border-t-2">

            {{-- Biaya --}}
            <div class="flex flex-col gap-[16px]">
                @foreach([
                    ['label' => 'Biaya Masuk', 'value' => $plan['masuk']],
                    ['label' => 'Biaya Bulanan', 'value' => $plan['bulanan']],
                    ['label' => 'Biaya Tahunan', 'value' => $plan['tahunan']],
                ] as $item)
                <div class="flex items-center justify-between gap-[12px]">
                    <span class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[16px]">{{ $item['label'] }}</span>
                    <span class="font-['Outfit'] font-bold text-[#262626] text-[15px] md:text-[16px] text-right">{{ $item['value'] }}</span>
                </div>
                @endforeach
            </div>

            <a href="/contact"
               class="bg-primary text-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[16px] px-[24px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all mt-auto">
                Tanya Info Biaya
            </a>
        </div>
        @endif
        @endforeach
    </div>

    {{-- Catatan --}}
    <div class="bg-primary-tint border-2 border-[#262626] flex flex-col gap-[16px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
        <div class="flex items-center gap-[12px]">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[24px] shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
            </svg>
            <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">Catatan Penting</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-[10px] md:gap-[14px]">
            @foreach([
                'Biaya dapat berubah sewaktu-waktu, hubungi kami untuk informasi terbaru.',
                'Tersedia kemudahan pembayaran dan keringanan biaya untuk santri berprestasi.',
                'Biaya masuk dibayarkan satu kali saat pertama mendaftar.',
                'Biaya sudah mencakup tempat tinggal (asrama) dan makan santri.',
                'Untuk informasi lengkap, hubungi kami di 082124880061.',
                'Konsultasi pendaftaran gratis dan tanpa biaya apapun.',
            ] as $note)
            <div class="flex gap-[10px] items-start">
                <div class="bg-primary border-2 border-[#262626] flex items-center justify-center size-[20px] rounded-[4px] shrink-0 mt-[2px]">
                    <svg class="size-[10px]" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6L9 17l-5-5"/>
                    </svg>
                </div>
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] md:text-[15px] leading-[1.5]">{{ $note }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
