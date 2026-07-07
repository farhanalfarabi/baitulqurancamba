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
                'emoji' => '📜',
                'title' => 'Legalitas Terjamin',
                'desc'  => 'Menyelenggarakan pendidikan formal yang sah secara hukum dengan kewenangan penuh menerbitkan ijazah resmi setara SMP dan SMA, sehingga masa depan akademis santri terjamin.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'emoji' => '👨‍🏫',
                'title' => 'Tenaga Pendidik Mumpuni',
                'desc'  => 'Perpaduan asatiz dan ustazaat ahli syariah dan tahfizh yang bersanad (lulusan IAI Stiba dan Pesantren Da\'i Ar-Rahman Qur\'anic College Bogor) dengan pendidik profesional umum lulusan UNM, UMI, dan UPRI.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'emoji' => '📚',
                'title' => 'Kurikulum Holistik',
                'desc'  => 'Kurikulum yang dirancang secara integratif — menggabungkan keunggulan ilmu agama, program tahfizh Al-Qur\'an, dan pengetahuan umum dalam satu kesatuan yang seimbang dan komprehensif.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'emoji' => '🌟',
                'title' => 'Pembentukan Karakter',
                'desc'  => 'Fokus utama pesantren adalah membentuk santri yang berakhlak mulia, disiplin, dan berkarakter kuat — tidak sekadar cerdas secara akademis, tetapi juga matang secara spiritual dan sosial.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'emoji' => '🎤',
                'title' => 'Kepemimpinan & Dakwah',
                'desc'  => 'Program pelatihan kepemimpinan dan manajemen dakwah yang terstruktur, membekali santri dengan kemampuan memimpin dan menyelenggarakan kegiatan dakwah secara efektif di berbagai lingkungan.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
            [
                'emoji' => '🌍',
                'title' => 'Berpidato Multibahasa',
                'desc'  => 'Santri dilatih untuk tampil percaya diri di hadapan publik dengan kemampuan berpidato dalam Bahasa Arab dan Inggris, memperluas jangkauan dakwah mereka di kancah nasional maupun internasional.',
                'bg'    => 'bg-[#fde8e8]',
            ],
            [
                'emoji' => '🤝',
                'title' => 'Layanan Bimbingan Konseling',
                'desc'  => 'Layanan BK yang intensif memastikan setiap santri mendapatkan pendampingan optimal dalam proses pembelajaran dan pengembangan diri, dengan pendekatan yang personal dan penuh perhatian.',
                'bg'    => 'bg-[#e8fdf0]',
            ],
            [
                'emoji' => '🏡',
                'title' => 'Lingkungan Belajar Suportif',
                'desc'  => 'Sinergi erat antara pengasuh, asatiz, dan wali santri menciptakan ekosistem pendidikan yang hangat, kondusif, dan saling mendukung — menjadikan pondok sebagai rumah kedua yang nyaman bagi para santri.',
                'bg'    => 'bg-[#e8f0fd]',
            ],
        ] as $i => $feature)
        <div data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 100 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $feature['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[14px] md:p-[16px] rounded-[12px] w-fit text-[28px] md:text-[32px]">
                {{ $feature['emoji'] }}
            </div>
            <div class="flex flex-col gap-[10px] md:gap-[12px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $feature['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">{{ $feature['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
