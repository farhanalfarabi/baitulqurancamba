{{-- Admissions Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col lg:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Text Content --}}
        <div class="w-full lg:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Penerimaan Santri</p>
            </div>
            <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[64px] leading-[1.2]">
                Bergabunglah Bersama Kami
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                Pondok Pesantren Tahfizh Baitul Qur'an Camba membuka pendaftaran untuk calon santri baru. Proses penerimaan kami dirancang sederhana, transparan, dan terbuka bagi semua yang bersungguh-sungguh ingin menghafal Al-Qur'an dan menuntut ilmu agama.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full lg:w-auto">
                <a href="#proses-pendaftaran" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Mulai Pendaftaran
                </a>
                <a href="/contact" class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Hubungi Kami
                </a>
            </div>
        </div>

        {{-- Info Cards --}}
        <div class="w-full lg:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px]">
            @foreach([
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />',
                    'title' => 'Proses Mudah',
                    'desc'  => 'Langkah pendaftaran yang sederhana dan transparan.',
                    'bg'    => 'bg-[#ffdecc]',
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                    'title' => 'Pendidikan Berkualitas',
                    'desc'  => 'Kurikulum terpadu: tahfizh, agama, dan akademik.',
                    'bg'    => 'bg-[#cce8ff]',
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                    'title' => 'Komunitas Islami',
                    'desc'  => 'Lingkungan pondok yang hangat dan mendukung.',
                    'bg'    => 'bg-[#ccffe8]',
                ],
                [
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                    'title' => 'Ijazah Resmi',
                    'desc'  => 'Diakui negara, setara SMP dan SMA.',
                    'bg'    => 'bg-[#fdf4e8]',
                ],
            ] as $card)
            <div class="{{ $card['bg'] }} border-2 border-[#262626] flex flex-col gap-[14px] p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[28px] md:size-[34px]">
                    {!! $card['icon'] !!}
                </svg>
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[16px] md:text-[20px] leading-[1.3]">{{ $card['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px] md:text-[15px] leading-[1.5]">{{ $card['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
