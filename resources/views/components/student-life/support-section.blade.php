{{-- Dukungan Santri Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Dukungan Pondok</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Dukungan untuk Santri</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Pondok Pesantren Tahfizh Baitul Qur'an Camba berkomitmen memberikan lingkungan yang suportif dan penuh perhatian, memastikan setiap santri tumbuh secara optimal secara akademik, spiritual, dan sosial.
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] w-full">
        {{-- Support Cards --}}
        <div class="flex flex-col gap-[20px] md:gap-[24px] flex-1">
            @foreach([
                [
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />',
                    'title' => 'Layanan Bimbingan Konseling',
                    'desc'  => 'Ustadz dan ustadzah pembimbing memberikan pendampingan intensif kepada santri dalam menghadapi tantangan belajar, perkembangan pribadi, dan kehidupan di pondok.',
                    'bg'    => 'bg-[#ffdecc]',
                ],
                [
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                    'title' => 'Pendampingan Akademik & Tahfizh',
                    'desc'  => 'Santri yang membutuhkan perhatian ekstra dalam hafalan maupun pelajaran umum mendapatkan bimbingan tambahan dari tenaga pendidik yang berpengalaman dan penuh dedikasi.',
                    'bg'    => 'bg-[#cce8ff]',
                ],
                [
                    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                    'title' => 'Sinergi Pengasuh & Wali Santri',
                    'desc'  => 'Kami membangun komunikasi yang erat antara pengasuh, asatiz, dan wali santri untuk memastikan perkembangan santri terpantau dan didukung dari berbagai sisi.',
                    'bg'    => 'bg-[#ccffe8]',
                ],
            ] as $support)
            <div class="bg-white border-2 border-[#262626] flex gap-[16px] md:gap-[24px] items-start p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $support['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] md:p-[14px] rounded-[12px] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[24px] md:size-[28px]">
                        {!! $support['icon'] !!}
                    </svg>
                </div>
                <div class="flex flex-col gap-[8px] md:gap-[10px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $support['title'] }}</h3>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $support['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- CTA Card --}}
        <div class="bg-[#ffefe5] border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[50px] rounded-[12px] lg:w-[400px] xl:w-[480px] shadow-[4px_4px_0px_#262626] justify-center">
            <div class="border-2 border-[#262626] rounded-[12px] overflow-hidden h-[160px] md:h-[180px]">
                <img src="{{ asset('images/pondok/tarbiah-2.jpg') }}" alt="Pembinaan Santri" class="w-full h-full object-cover">
            </div>
            <div class="flex flex-col gap-[14px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[26px] md:text-[30px] leading-[1.3]">Setiap Santri Berkembang di Sini</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[17px] leading-[1.5]">
                    Tim pengasuh kami bekerja keras memastikan setiap santri merasa didukung, diarahkan, dan siap mencapai potensi terbaiknya.
                </p>
            </div>
            <div class="flex flex-col gap-[12px]">
                @foreach(['Pembimbing berdedikasi penuh', 'Pemantauan perkembangan berkala', 'Lingkungan islami yang aman', 'Komunikasi terbuka dengan wali'] as $item)
                <div class="flex gap-[10px] items-center">
                    <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center size-[26px] rounded-[6px] shrink-0">
                        <svg class="size-[12px]" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[14px] md:text-[16px] leading-[1.5]">{{ $item }}</p>
                </div>
                @endforeach
            </div>
            <a href="/admissions" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[15px] md:text-[16px] px-[24px] py-[12px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>
