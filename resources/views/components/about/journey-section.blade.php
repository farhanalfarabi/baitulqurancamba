{{-- Our Progressive Journey / Timeline Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Perjalanan Pondok</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Sejarah Kami</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Perjalanan Pondok Pesantren Tahfizh Baitul Qur'an Camba sejak berdiri tahun 2016 hingga berkembang menjadi lembaga pendidikan Islam yang dipercaya masyarakat.
        </p>
    </div>

    {{-- Timeline Items --}}
    <div class="flex flex-col gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'year'  => '2016',
                'title' => 'Berdiri dan Memulai',
                'desc'  => 'Pondok Pesantren Tahfizh Baitul Qur\'an Camba resmi berdiri pada tahun 2016 dengan visi mencetak generasi Qur\'ani. Dimulai dengan jumlah santri yang terbatas, pondok ini hadir sebagai jawaban atas kebutuhan masyarakat akan lembaga pendidikan Islam yang berfokus pada tahfizh Al-Qur\'an.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'year'  => '2017–2019',
                'title' => 'Pengembangan Kurikulum',
                'desc'  => 'Pondok mulai memperkuat kurikulum dengan memadukan pendidikan tahfizh, ilmu agama, dan kurikulum nasional. Program dakwah internal pun mulai dijalankan untuk mengasah kemampuan muballigh para santri sejak dini.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'year'  => '2020–2022',
                'title' => 'Izin Resmi & Ijazah',
                'desc'  => 'Pondok Pesantren Tahfizh Baitul Qur\'an Camba resmi memperoleh izin operasional sekolah dan kewenangan menerbitkan ijazah. Pencapaian ini menjadi tonggak penting yang memperkuat kepercayaan masyarakat terhadap kualitas pendidikan pondok.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'year'  => '2023–Kini',
                'title' => 'Tumbuh & Berkembang',
                'desc'  => 'Pondok terus bertumbuh dengan semakin banyaknya santri yang bergabung dari berbagai daerah. Program eskul, kepemimpinan, dan dakwah eksternal terus diperkuat untuk menjawab tantangan zaman dan mewujudkan generasi muhaffizh, muballigh, dan mujaahid.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
        ] as $i => $item)
        <div class="flex flex-col md:flex-row gap-[20px] md:gap-[40px] items-start w-full">
            {{-- Year badge --}}
            <div class="{{ $item['bg'] }} border-2 border-[#262626] flex items-center justify-center px-[24px] py-[16px] rounded-[12px] shrink-0 shadow-[4px_4px_0px_#262626] min-w-[140px] md:min-w-[180px]">
                <p class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[28px] leading-[1.2] text-center">{{ $item['year'] }}</p>
            </div>
            {{-- Content --}}
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[12px] p-[24px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[28px] leading-[1.3]">{{ $item['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">{{ $item['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
