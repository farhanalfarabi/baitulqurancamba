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
                ['emoji' => '📖', 'title' => 'Tahfizh, Tahsin & Tajwid',          'desc' => 'Program menghafal Al-Qur\'an 30 juz secara terstruktur, disertai peningkatan kualitas bacaan melalui tahsin dan penguasaan ilmu tajwid yang mendalam.',             'bg' => 'bg-[#ffdecc]'],
                ['emoji' => '🎤', 'title' => 'Pelatihan Muballigh',                'desc' => 'Membekali santri dengan kemampuan menyampaikan dakwah secara efektif, percaya diri, dan menyentuh hati — baik di lingkungan pondok maupun masyarakat luas.',          'bg' => 'bg-[#cce8ff]'],
                ['emoji' => '🗂️', 'title' => 'Manajemen & Keterampilan Dakwah',   'desc' => 'Santri dilatih merancang, mengelola, dan menyelenggarakan kegiatan dakwah secara sistematis dan profesional sebagai bekal pengabdian kepada umat.',                 'bg' => 'bg-[#ccffe8]'],
                ['emoji' => '🌟', 'title' => 'Pengembangan Karakter',              'desc' => 'Pembentukan akhlak mulia, kedisiplinan, dan integritas melalui lingkungan pesantren yang religius dan program pembinaan yang konsisten dan terarah.',                 'bg' => 'bg-[#fdf4e8]'],
                ['emoji' => '📜', 'title' => 'Sanadisasi Al-Qur\'an & Hadits',    'desc' => 'Proses penerimaan dan penelusuran sanad keilmuan secara langsung, menghubungkan santri dengan mata rantai ulama hingga Rasulullah ﷺ.',                              'bg' => 'bg-[#f4e8fd]'],
                ['emoji' => '👑', 'title' => 'Leadership',                         'desc' => 'Pelatihan kepemimpinan yang membangun mental pemimpin — santri belajar mengambil keputusan, memimpin tim, dan bertanggung jawab atas komunitas sekitarnya.',            'bg' => 'bg-[#fde8e8]'],
                ['emoji' => '🌍', 'title' => 'Berpidato Bahasa Arab & Inggris',   'desc' => 'Program khusus melatih kemampuan berpidato dalam Bahasa Arab dan Inggris, membuka jangkauan dakwah santri ke tingkat nasional dan internasional.',                    'bg' => 'bg-[#e8fdf0]'],
                ['emoji' => '🕌', 'title' => 'Dirosah Islamiyah',                 'desc' => 'Kajian ilmu-ilmu Islam secara komprehensif — meliputi fiqh, aqidah, sirah, tafsir, dan hadits — yang membentuk pemahaman agama yang kokoh dan berakar kuat.',         'bg' => 'bg-[#e8f0fd]'],
                ['emoji' => '📋', 'title' => 'Kurikulum Pemerintah',              'desc' => 'Mata pelajaran umum sesuai kurikulum nasional yang memastikan santri memiliki bekal akademis yang setara, dengan ijazah resmi yang diakui secara hukum.',              'bg' => 'bg-[#fdf0e8]'],
            ] as $subject)
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[14px] md:gap-[16px] p-[20px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
                <div class="{{ $subject['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[12px] rounded-[10px] w-fit text-[24px] md:text-[28px]">
                    {{ $subject['emoji'] }}
                </div>
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $subject['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $subject['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Featured Program Card --}}
        <div class="bg-[#ffefe5] border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[50px] rounded-[12px] lg:w-[420px] xl:w-[500px] shadow-[4px_4px_0px_#262626]">
            <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center p-[20px] rounded-[12px] text-[48px] w-fit">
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
                    <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center size-[28px] rounded-[6px] shrink-0">
                        <svg class="size-[14px]" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[16px] leading-[1.5]">{{ $item }}</p>
                </div>
                @endforeach
            </div>
            <a href="/admissions" class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>
