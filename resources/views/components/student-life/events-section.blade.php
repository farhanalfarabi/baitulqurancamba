{{-- Kegiatan & Perayaan Section --}}
<section id="kegiatan" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Agenda Pondok</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Kegiatan & Agenda</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[800px]">
            Pondok Pesantren Tahfizh Baitul Qur'an Camba menyelenggarakan berbagai kegiatan rutin dan tahunan yang memperkaya pengalaman santri serta mempererat hubungan antara santri, pengasuh, dan wali santri.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />',
                'title' => 'Hari Olahraga & Perlombaan',
                'desc'  => 'Ajang kompetisi olahraga dan perlombaan antar santri yang menyenangkan — memupuk semangat sportivitas, kerja sama tim, dan kebanggaan bersama.',
                'bg'    => 'bg-[#ffdecc]',
                'date'  => 'Setiap Tahun',
                'img'   => 'images/pondok/eskul-takraw.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 3.741-3.342M12 13.489V21" />',
                'title' => 'Wisuda & Khatmul Qur\'an',
                'desc'  => 'Momen bersejarah bagi santri yang telah menyelesaikan hafalan Al-Qur\'an — dirayakan bersama keluarga dan seluruh civitas pondok sebagai pencapaian luar biasa.',
                'bg'    => 'bg-[#cce8ff]',
                'date'  => 'Setiap Tahun',
                'img'   => 'images/pondok/upacara.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />',
                'title' => 'Pekan Leadership',
                'desc'  => 'Serangkaian pelatihan dan simulasi kepemimpinan intensif yang dirancang untuk membentuk santri menjadi pemimpin yang amanah, berani, dan berkarakter islami.',
                'bg'    => 'bg-[#ccffe8]',
                'date'  => 'Berkala',
                'img'   => 'images/pondok/leadership-2.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m-1.394-9.52a23.853 23.853 0 0 0-8.835-2.535" />',
                'title' => 'Kompetisi Dakwah & Pidato',
                'desc'  => 'Santri unjuk kemampuan berdakwah dan berpidato dalam Bahasa Arab dan Inggris — mengasah kepercayaan diri dan keterampilan komunikasi di depan khalayak.',
                'bg'    => 'bg-[#fdf4e8]',
                'date'  => 'Berkala',
                'img'   => 'images/pondok/pidato-3-bahasa.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />',
                'title' => 'Kajian & Taklim Rutin',
                'desc'  => 'Kegiatan taklim kitab kuning dan kajian ilmu agama yang berlangsung secara rutin, memperdalam pemahaman santri terhadap syariah dan akhlak islami.',
                'bg'    => 'bg-[#f4e8fd]',
                'date'  => 'Rutin',
                'img'   => 'images/pondok/taklim-kitab-kuning.jpg',
            ],
            [
                'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
                'title' => 'Pertemuan Wali Santri',
                'desc'  => 'Forum silaturahmi antara pengasuh dan wali santri yang mempererat komunikasi, menyampaikan perkembangan santri, dan memperkuat sinergi pendidikan bersama.',
                'bg'    => 'bg-[#fde8e8]',
                'date'  => 'Berkala',
                'img'   => 'images/pondok/rumah-tamu.jpg',
            ],
        ] as $event)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[0px] rounded-[12px] shadow-[4px_4px_0px_#262626] overflow-hidden">
            <div class="{{ $event['bg'] }} border-b-2 border-[#262626] overflow-hidden h-[160px] md:h-[180px]">
                <img src="{{ asset($event['img']) }}" alt="{{ $event['title'] }}" class="w-full h-full object-cover">
            </div>
            <div class="flex flex-col gap-[12px] p-[24px] md:p-[30px]">
                <div class="flex items-start justify-between gap-[10px]">
                    <div class="{{ $event['bg'] }} border-2 border-[#262626] flex items-center justify-center p-[10px] rounded-[10px] shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#262626" class="size-[22px]">
                            {!! $event['icon'] !!}
                        </svg>
                    </div>
                    <span class="bg-primary-wash border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[12px] md:text-[13px] px-[10px] py-[4px] rounded-[6px] whitespace-nowrap self-start">{{ $event['date'] }}</span>
                </div>
                <div class="flex flex-col gap-[8px]">
                    <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[20px] leading-[1.3]">{{ $event['title'] }}</h3>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[15px] leading-[1.5]">{{ $event['desc'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
