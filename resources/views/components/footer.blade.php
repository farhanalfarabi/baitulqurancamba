{{-- Footer --}}
<footer class="bg-white border-2 border-[#262626] flex flex-col gap-[40px] md:gap-[50px] items-start overflow-hidden pb-[40px] pt-[60px] md:pt-[100px] px-[24px] md:px-[60px] xl:px-[113px] rounded-[12px] shadow-[6px_6px_0px_2px_#1e1e1e] w-full mt-[40px] md:mt-[50px]">

    {{-- Main Footer Content --}}
    <div class="flex flex-col lg:flex-row gap-[50px] lg:gap-[80px] items-start w-full">
        {{-- Brand Column --}}
        <div class="flex flex-col gap-[30px] md:gap-[50px] items-start w-full lg:w-[400px] xl:w-[519px]">
            <div class="flex flex-col gap-[16px] md:gap-[20px] items-start w-full">
                <a href="/" class="flex items-center gap-[12px]">
                    <img src="{{ asset('build/assets/logo.png') }}" alt="Logo Baitul Qur'an Camba" class="h-8 w-8 md:h-10 md:w-10 object-contain shrink-0">
                    <div class="bg-[#ff8d4d] border-2 border-[#262626] px-[16px] py-[10px] rounded-[8px]">
                        <span class="font-['Raleway'] font-bold text-white text-[20px] md:text-[22px] leading-none">Baitul Qur'an Camba</span>
                    </div>
                </a>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[16px] md:text-[18px] leading-[1.6]">
                    Pondok Pesantren Tahfizh Baitul Qur'an Camba berkomitmen membina santri berilmu dan berakhlak mulia melalui pendidikan terpadu.
                </p>
            </div>
            <div class="flex flex-col gap-[16px] md:gap-[20px] items-start w-full">
                {{-- Alamat --}}
                <div class="flex gap-[10px] items-start w-full">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0 mt-[2px]">
                        <svg class="size-[20px] md:size-[22px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] leading-[1.6]">Jumpulu, Link. Mallisu, Kelurahan Cempaniga, Kecamatan Camba, Kabupaten Maros, Sulawesi Selatan, Indonesia</p>
                </div>
                {{-- Telepon --}}
                <div class="flex gap-[10px] items-center w-full">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0">
                        <svg class="size-[20px] md:size-[22px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <a href="tel:082124880061" class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] leading-[1.5] hover:text-[#ff8d4d] transition-colors">082124880061</a>
                </div>
                {{-- Email --}}
                <div class="flex gap-[10px] items-center w-full">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0">
                        <svg class="size-[20px] md:size-[22px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <a href="mailto:ponpestahfizhbaitulqurancamba@gmail.com" class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] leading-[1.5] hover:text-[#ff8d4d] transition-colors break-all">ponpestahfizhbaitulqurancamba@gmail.com</a>
                </div>
                {{-- Instagram --}}
                <div class="flex gap-[10px] items-center w-full">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[6px] shrink-0">
                        <svg class="size-[20px] md:size-[22px]" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                        </svg>
                    </div>
                    <a href="https://instagram.com/baitulqurancambaofficial" target="_blank" class="font-['Outfit'] font-medium text-[#262626] text-[15px] md:text-[17px] leading-[1.5] hover:text-[#ff8d4d] transition-colors">@baitulqurancambaofficial</a>
                </div>
            </div>
        </div>

        {{-- Links Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-[40px] lg:gap-[50px] xl:gap-[60px] flex-1 w-full">
            @foreach([
                ['title' => 'Beranda',     'links' => [['label' => 'Tentang Kami', 'href' => '/about'], ['label' => 'Keunggulan', 'href' => '/academics'], ['label' => 'Testimoni', 'href' => '/'], ['label' => 'FAQ', 'href' => '/']]],
                ['title' => 'Akademik',    'links' => [['label' => 'Program SMP', 'href' => '/academics'], ['label' => 'Program SMA', 'href' => '/academics'], ['label' => 'Tahfizh', 'href' => '/academics'], ['label' => 'Kurikulum', 'href' => '/academics']]],
                ['title' => 'Penerimaan',  'links' => [['label' => 'Alur Pendaftaran', 'href' => '/admissions'], ['label' => 'Biaya Pendidikan', 'href' => '/admissions'], ['label' => 'Syarat Masuk', 'href' => '/admissions'], ['label' => 'Daftar Sekarang', 'href' => '/admissions']]],
                ['title' => 'Hubungi',     'links' => [['label' => 'Kontak Kami', 'href' => '/contact'], ['label' => 'Lokasi Pondok', 'href' => '/contact'], ['label' => 'Kehidupan Santri', 'href' => '/student-life'], ['label' => 'Galeri', 'href' => '/academics']]],
            ] as $col)
            <div class="flex flex-col gap-[16px] md:gap-[24px] items-start">
                <p class="font-['Raleway'] font-bold text-[#1a1a1a] text-[18px] md:text-[20px] leading-[1.3]">{{ $col['title'] }}</p>
                <div class="flex flex-col gap-[10px] md:gap-[16px] items-start w-full">
                    @foreach($col['links'] as $link)
                    <a href="{{ $link['href'] }}" class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5] hover:text-[#ff8d4d] transition-colors">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Divider --}}
    <hr class="border-[#262626] border-t-2 w-full">

    {{-- Bottom Bar --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-[16px] w-full">
        <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5] text-center sm:text-left">
            &copy; 2026 Baitul Qur'an Camba. All Rights Reserved.
        </p>
        <div class="flex flex-wrap gap-[16px] md:gap-[20px] items-center justify-center">
            @foreach(['Kebijakan Privasi', 'Syarat & Ketentuan'] as $item)
            <a href="#" class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5] hover:text-[#ff8d4d] transition-colors">{{ $item }}</a>
            @endforeach
        </div>
    </div>
</footer>
