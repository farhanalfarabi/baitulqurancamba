{{-- Testimonials Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-center py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Kata Mereka 🤗</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Testimoni Wali Santri</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Kepercayaan wali santri adalah cerminan nyata dari kualitas pembinaan dan pendidikan yang kami berikan di Pondok Pesantren Tahfizh Baitul Qur'an Camba.
        </p>
    </div>

    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] lg:gap-[50px] items-stretch w-full">
        @foreach([
            [
                'name'  => 'Ummu Hafizh',
                'role'  => 'Wali Santri Angkatan 2022',
                'text'  => 'Alhamdulillah, anak saya sudah hafal 15 juz dalam dua tahun. Yang paling saya syukuri bukan hanya hafalannya, tapi akhlaknya yang berubah jauh lebih baik — lebih disiplin, lebih sopan, dan lebih semangat beribadah.',
                'stars' => 5,
            ],
            [
                'name'  => 'Abu Abdillah',
                'role'  => 'Wali Santri Angkatan 2023',
                'text'  => 'Saya sempat ragu melepas anak masuk pesantren di usia SMP, tapi ternyata keputusan terbaik. Para ustadz sangat perhatian, dan pondok memberikan lingkungan yang benar-benar islami. Anak saya sekarang sudah bisa memimpin shalat dan ceramah.',
                'stars' => 5,
            ],
            [
                'name'  => 'Ummul Khair',
                'role'  => 'Wali Santri Angkatan 2021',
                'text'  => 'Pilihan masuk Baitul Qur\'an Camba adalah salah satu keputusan terbaik keluarga kami. Ijazahnya diakui negara, tahfizhnya serius, dan yang terpenting — anak saya tumbuh menjadi pribadi yang berakhlak mulia dan siap menjadi da\'i.',
                'stars' => 5,
            ],
        ] as $i => $t)
        <div data-aos="fade-up" data-aos-delay="{{ $i * 120 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <div class="flex gap-[6px]">
                @for ($s = 0; $s < $t['stars']; $s++)
                <svg class="size-[20px] md:size-[24px] text-[#ff8d4d]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                @endfor
            </div>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5] flex-1">"{{ $t['text'] }}"</p>
            <div class="flex items-center gap-[14px]">
                <div class="bg-[#ffdecc] border-2 border-[#262626] flex items-center justify-center rounded-full size-[48px] shrink-0 text-[22px]">
                    🧕
                </div>
                <div class="flex flex-col gap-[2px]">
                    <p class="font-['Outfit'] font-semibold text-[#262626] text-[18px] md:text-[20px] leading-[1.5]">{{ $t['name'] }}</p>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px] md:text-[16px] leading-[1.5]">{{ $t['role'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
