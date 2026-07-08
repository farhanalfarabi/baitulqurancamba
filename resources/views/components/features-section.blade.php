{{-- Features / Why Choose Us Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap text-center">Mengapa Memilih Kami</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Keunggulan Kami</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Pondok Pesantren Tahfizh Baitul Qur'an Camba hadir dengan program terpadu yang membekali santri dengan ilmu agama, hafalan Al-Qur'an, dan karakter mulia untuk menghadapi kehidupan nyata.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                'title' => 'Ijazah Resmi Negara',
                'desc'  => 'Pendidikan formal yang sah secara hukum dengan kewenangan penuh menerbitkan ijazah resmi setara SMP dan SMA yang diakui negara.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                'title' => 'Hafalan Al-Qur\'an 30 Juz',
                'desc'  => 'Program tahfizh terstruktur yang membimbing santri menghafal Al-Qur\'an 30 juz dengan metode yang teruji di bawah bimbingan ustadz dan ustadzah bersanad.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                'title' => 'Asrama Full-Time',
                'desc'  => 'Santri tinggal di lingkungan pesantren selama 24 jam, membentuk kebiasaan islami, kedisiplinan, dan kemandirian dalam keseharian yang terstruktur.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />',
                'title' => 'Sanad Keilmuan Bersambung',
                'desc'  => 'Ilmu yang diajarkan tersambung sanadnya hingga Rasulullah ﷺ melalui jalur ulama yang terpercaya — menjamin keaslian dan keabsahan keilmuan santri.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />',
                'title' => 'Lingkungan Islami Terpadu',
                'desc'  => 'Bebas dari gadget dan pengaruh negatif, santri tumbuh dalam ekosistem yang mendukung pembentukan akhlak mulia, disiplin ibadah, dan karakter kepemimpinan.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m-1.394-9.52a23.853 23.853 0 0 0-8.835-2.535" />',
                'title' => 'Dakwah & Kepemimpinan',
                'desc'  => 'Santri dipersiapkan menjadi muballigh dan pemimpin yang siap terjun ke masyarakat — dibekali keterampilan dakwah, pidato multibahasa, dan manajemen kegiatan islami.',
                'bg'    => 'bg-[#fde8e8]',
            ],
        ] as $i => $feature)
        <div data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[30px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $feature['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] md:p-[16px] rounded-[12px] w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[28px] md:size-[32px]">
                    {!! $feature['icon'] !!}
                </svg>
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $feature['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[16px] md:text-[18px] leading-[1.5]">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
