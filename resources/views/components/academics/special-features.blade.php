{{-- Special Features / Keunggulan Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Keunggulan Kami</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Keunggulan Pondok</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            Pondok Pesantren Tahfizh Baitul Qur'an Camba hadir dengan keunggulan yang menyeluruh — dari legalitas pendidikan yang terjamin, tenaga pendidik berkualitas, hingga kurikulum holistik yang memadukan ilmu agama, tahfizh, dan pengetahuan umum.
        </p>
    </div>

    {{-- Features Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',
                'title' => 'Legalitas Terjamin',
                'desc'  => 'Menyelenggarakan pendidikan formal yang sah secara hukum dengan kewenangan penuh menerbitkan ijazah resmi setara SMP dan SMA, sehingga masa depan akademis santri terjamin.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M12 13.489V21" />',
                'title' => 'Tenaga Pendidik Mumpuni',
                'desc'  => 'Perpaduan asatiz dan ustazaat ahli syariah dan tahfizh yang bersanad (lulusan IAI Stiba dan Pesantren Da\'i Ar-Rahman Qur\'anic College Bogor) dengan pendidik profesional umum lulusan UNM, UMI, dan UPRI.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                'title' => 'Kurikulum Holistik',
                'desc'  => 'Kurikulum yang dirancang secara integratif — menggabungkan keunggulan ilmu agama, program tahfizh Al-Qur\'an, dan pengetahuan umum dalam satu kesatuan yang seimbang dan komprehensif.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />',
                'title' => 'Pembentukan Karakter',
                'desc'  => 'Fokus utama pesantren adalah membentuk santri yang berakhlak mulia, disiplin, dan berkarakter kuat — tidak sekadar cerdas secara akademis, tetapi juga matang secara spiritual dan sosial.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 1 8.835-2.535m0 0A23.74 23.74 0 0 1 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />',
                'title' => 'Kepemimpinan & Dakwah',
                'desc'  => 'Program pelatihan kepemimpinan dan manajemen dakwah yang terstruktur, membekali santri dengan kemampuan memimpin dan menyelenggarakan kegiatan dakwah secara efektif di berbagai lingkungan.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />',
                'title' => 'Berpidato Multibahasa',
                'desc'  => 'Santri dilatih untuk tampil percaya diri di hadapan publik dengan kemampuan berpidato dalam Bahasa Arab dan Inggris, memperluas jangkauan dakwah mereka di kancah nasional maupun internasional.',
                'bg'    => 'bg-[#fde8e8]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />',
                'title' => 'Layanan Bimbingan Konseling',
                'desc'  => 'Layanan BK yang intensif memastikan setiap santri mendapatkan pendampingan optimal dalam proses pembelajaran dan pengembangan diri, dengan pendekatan yang personal dan penuh perhatian.',
                'bg'    => 'bg-[#e8fdf0]',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 11.204 3.045c.209-.222.499-.345.8-.345s.591.123.8.345L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',
                'title' => 'Lingkungan Belajar Suportif',
                'desc'  => 'Sinergi erat antara pengasuh, asatiz, dan wali santri menciptakan ekosistem pendidikan yang hangat, kondusif, dan saling mendukung — menjadikan pondok sebagai rumah kedua yang nyaman bagi para santri.',
                'bg'    => 'bg-[#e8f0fd]',
            ],
        ] as $i => $feature)
        <div data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $feature['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] md:p-[16px] rounded-[12px] w-fit">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[28px] md:size-[32px]">
                    {!! $feature['icon'] !!}
                </svg>
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $feature['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
