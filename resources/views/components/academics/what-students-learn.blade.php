{{-- Kurikulum Program Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Program Kami</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Kurikulum Program</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            Kurikulum kami dirancang secara holistik untuk membentuk santri yang unggul secara agama, akademik, dan karakter — memadukan ilmu syariah, tahfizh Al-Qur'an, dan pengetahuan umum dalam satu program yang terstruktur.
        </p>
    </div>

    {{-- Subjects with Tabs-style layout --}}
    <div class="flex flex-col lg:flex-row gap-[30px] md:gap-[40px] w-full">
        {{-- Subject Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px] md:gap-[20px] flex-1">
            @foreach([
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />', 'title' => 'Tahfizh, Tahsin & Tajwid',        'desc' => 'Program menghafal Al-Qur\'an 30 juz secara terstruktur, disertai peningkatan kualitas bacaan melalui tahsin dan penguasaan ilmu tajwid yang mendalam.',             'bg' => 'bg-[#ffdecc]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 1 8.835-2.535m0 0A23.74 23.74 0 0 1 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />',  'title' => 'Pelatihan Muballigh',              'desc' => 'Membekali santri dengan kemampuan menyampaikan dakwah secara efektif, percaya diri, dan menyentuh hati — baik di lingkungan pondok maupun masyarakat luas.',          'bg' => 'bg-[#cce8ff]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />',                                                                                                                                                                                                                                                                                                                                                                                                                                                                    'title' => 'Manajemen & Keterampilan Dakwah', 'desc' => 'Santri dilatih merancang, mengelola, dan menyelenggarakan kegiatan dakwah secara sistematis dan profesional sebagai bekal pengabdian kepada umat.',                 'bg' => 'bg-[#ccffe8]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />',                                                                                                          'title' => 'Pengembangan Karakter',            'desc' => 'Pembentukan akhlak mulia, kedisiplinan, dan integritas melalui lingkungan pesantren yang religius dan program pembinaan yang konsisten dan terarah.',                 'bg' => 'bg-[#fdf4e8]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />',                                                                                                                                                                                                                                                                                                                                                                                                         'title' => 'Sanadisasi Al-Qur\'an & Hadits',  'desc' => 'Proses penerimaan dan penelusuran sanad keilmuan secara langsung, menghubungkan santri dengan mata rantai ulama hingga Rasulullah ﷺ.',                              'bg' => 'bg-[#f4e8fd]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />',                                                             'title' => 'Leadership',                      'desc' => 'Pelatihan kepemimpinan yang membangun mental pemimpin — santri belajar mengambil keputusan, memimpin tim, dan bertanggung jawab atas komunitas sekitarnya.',            'bg' => 'bg-[#fde8e8]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />', 'title' => 'Berpidato Bahasa Arab & Inggris',  'desc' => 'Program khusus melatih kemampuan berpidato dalam Bahasa Arab dan Inggris, membuka jangkauan dakwah santri ke tingkat nasional dan internasional.',                    'bg' => 'bg-[#e8fdf0]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 11.204 3.045c.209-.222.499-.345.8-.345s.591.123.8.345L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />',                                                                                                                                                                                                                                                                                                                                     'title' => 'Dirosah Islamiyah',               'desc' => 'Kajian ilmu-ilmu Islam secara komprehensif — meliputi fiqh, aqidah, sirah, tafsir, dan hadits — yang membentuk pemahaman agama yang kokoh dan berakar kuat.',         'bg' => 'bg-[#e8f0fd]'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />',                                                                                                                                                                                                                                                                                              'title' => 'Kurikulum Pemerintah',            'desc' => 'Mata pelajaran umum sesuai kurikulum nasional yang memastikan santri memiliki bekal akademis yang setara, dengan ijazah resmi yang diakui secara hukum.',              'bg' => 'bg-[#fdf0e8]'],
            ] as $subject)
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[14px] md:gap-[16px] p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $subject['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] rounded-[10px] w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[24px] md:size-[28px]">
                        {!! $subject['icon'] !!}
                    </svg>
                </div>
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $subject['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $subject['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Featured Program Card --}}
        <div class="bg-primary-tint border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[50px] rounded-[12px] lg:w-[420px] xl:w-[500px] shadow-[4px_4px_0px_#262626]">
            <div class="bg-primary border-2 border-[#262626] flex items-center justify-center p-[20px] rounded-[12px] text-[48px] w-fit">
                🎓
            </div>
            <div class="flex flex-col gap-[16px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[28px] md:text-[34px] leading-[1.3]">Kurikulum Holistik</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5]">
                    Kurikulum kami memadukan ilmu agama, tahfizh, dan pendidikan umum dalam satu kesatuan yang seimbang — mempersiapkan santri menjadi generasi yang berilmu, berakhlak, dan siap berkontribusi bagi umat.
                </p>
            </div>
            <div class="flex flex-col gap-[12px]">
                @foreach([
                    'Ijazah Resmi Setara SMP & SMA',
                    'Sanad Keilmuan Bersambung',
                    'Pembinaan Karakter Intensif',
                    'Program Dakwah Internal & Eksternal',
                ] as $item)
                <div class="flex gap-[12px] items-center">
                    <div class="bg-primary border-2 border-[#262626] flex items-center justify-center size-[28px] rounded-[6px] shrink-0">
                        <svg class="size-[14px]" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[16px] leading-[1.5]">{{ $item }}</p>
                </div>
                @endforeach
            </div>
            <a href="/admissions" class="bg-primary border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>
