{{-- Aktivitas Ekstrakurikuler Section --}}
<section id="aktivitas" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Kegiatan Santri</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Aktivitas & Ekstrakurikuler</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            Selain program tahfizh dan akademik, santri Baitul Qur'an Camba difasilitasi berbagai kegiatan ekstrakurikuler yang dirancang untuk mengembangkan potensi, membangun karakter, dan mempersiapkan mereka menjadi pribadi yang tangguh dan bermanfaat.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />',
                'title' => 'Olahraga & Atletik',
                'desc'  => 'Santri dapat mengikuti berbagai cabang olahraga seperti futsal, takraw, dan voli. Olahraga membangun semangat tim, kebugaran fisik, dan kedisiplinan dalam diri santri.',
                'bg'    => 'bg-[#ffdecc]',
                'img'   => 'images/pondok/eskul-futsal.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m-1.394-9.52a23.853 23.853 0 0 0-8.835-2.535" />',
                'title' => 'Keterampilan Dakwah',
                'desc'  => 'Program khusus yang melatih santri untuk berdakwah secara efektif — mulai dari teknik berbicara di depan umum, penyampaian materi, hingga pengelolaan kegiatan dakwah.',
                'bg'    => 'bg-[#cce8ff]',
                'img'   => 'images/pondok/eskul-keterampilan-dakwah.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />',
                'title' => 'Pidato Multibahasa',
                'desc'  => 'Santri dilatih berpidato dalam Bahasa Arab dan Inggris, membuka wawasan global dan mempersiapkan mereka untuk tampil percaya diri di berbagai forum dakwah nasional maupun internasional.',
                'bg'    => 'bg-[#ccffe8]',
                'img'   => 'images/pondok/pidato-3-bahasa.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
                'title' => 'Pelatihan Leadership',
                'desc'  => 'Program kepemimpinan yang membentuk mental pemimpin — santri belajar mengambil keputusan, memimpin tim, dan bertanggung jawab atas komunitas di sekitarnya.',
                'bg'    => 'bg-[#fdf4e8]',
                'img'   => 'images/pondok/leadership.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />',
                'title' => 'Voli & Takraw',
                'desc'  => 'Olahraga permainan yang melatih koordinasi, kerja sama tim, dan sportivitas. Santri mengikuti latihan rutin dan kompetisi antar tim di lingkungan pondok.',
                'bg'    => 'bg-[#f4e8fd]',
                'img'   => 'images/pondok/eskul-volly.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />',
                'title' => 'Tarbiah & Pembinaan',
                'desc'  => 'Kegiatan tarbiah rutin yang membentuk karakter islami santri — meliputi pembinaan akhlak, penguatan aqidah, dan pembiasaan amal ibadah dalam kehidupan sehari-hari.',
                'bg'    => 'bg-[#fde8e8]',
                'img'   => 'images/pondok/tarbiah.jpg',
            ],
        ] as $activity)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[0px] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="{{ $activity['bg'] }} border-b-2 border-[#262626] overflow-hidden h-[180px] md:h-[200px]">
                <img src="{{ asset($activity['img']) }}" alt="{{ $activity['title'] }}" class="w-full h-full object-cover">
            </div>
            <div class="flex flex-col gap-[16px] md:gap-[20px] p-[24px] md:p-[30px]">
                <div class="flex items-center gap-[12px]">
                    <div class="{{ $activity['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[10px] rounded-[10px] shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[22px]">
                            {!! $activity['icon'] !!}
                        </svg>
                    </div>
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[22px] leading-[1.3]">{{ $activity['title'] }}</h3>
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $activity['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
