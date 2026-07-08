{{-- Awards & Recognitions Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Pencapaian Kami</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Pencapaian Pondok</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            Sejak berdiri tahun 2016, Pondok Pesantren Tahfizh Baitul Qur'an Camba terus tumbuh dan mencatat berbagai pencapaian yang menjadi bukti nyata kualitas pembinaan santri.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                'title' => 'Santri Hafizh Qur\'an',
                'year'  => 'Setiap Tahun',
                'org'   => 'Program Tahfizh 30 Juz',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                'title' => 'Ijazah Resmi Negara',
                'year'  => 'Sejak 2020',
                'org'   => 'Izin Operasional Resmi',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m-1.394-9.52a23.853 23.853 0 0 0-8.835-2.535" />',
                'title' => 'Muballigh & Da\'i',
                'year'  => 'Setiap Tahun',
                'org'   => 'Program Dakwah Eksternal',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                'title' => 'Santri Aktif Berkembang',
                'year'  => 'Terus Bertumbuh',
                'org'   => 'Dari Berbagai Daerah',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />',
                'title' => 'Sanad Bersambung',
                'year'  => 'Sejak 2016',
                'org'   => 'Keilmuan Terpercaya',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                'title' => 'Asrama Islami',
                'year'  => 'Sejak Berdiri',
                'org'   => 'Lingkungan Terpadu 24 Jam',
                'bg'    => 'bg-[#fde8e8]',
            ],
        ] as $award)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $award['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[20px] rounded-[12px] w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[40px] md:size-[48px]">
                    {!! $award['icon'] !!}
                </svg>
            </div>
            <div class="flex flex-col gap-[8px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $award['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-primary text-[14px] md:text-[16px] leading-[1.5]">{{ $award['org'] }}</p>
                <div class="bg-primary-wash border-2 border-[#262626] flex items-center justify-center px-[12px] py-[4px] rounded-[6px] w-fit">
                    <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] leading-[1.5]">{{ $award['year'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
