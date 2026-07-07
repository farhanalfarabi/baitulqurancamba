{{-- Rooms Gallery Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Galeri Pondok</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Galeri Fasilitas & Kegiatan</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Sekilas pandang suasana kehidupan di Pondok Pesantren Tahfizh Baitul Qur'an Camba — dari kegiatan belajar, ibadah, hingga fasilitas yang tersedia untuk para santri.
        </p>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-[10px] md:gap-[14px] items-center w-full" x-data="{ activeTab: 'belajar' }">
        @foreach([
            ['id' => 'belajar',    'label' => 'Kegiatan Belajar'],
            ['id' => 'tahfidz',   'label' => 'Tahfidz & Taklim'],
            ['id' => 'eskul',     'label' => 'Ekstrakurikuler'],
            ['id' => 'fasilitas', 'label' => 'Fasilitas'],
            ['id' => 'kegiatan',  'label' => 'Kegiatan Lainnya'],
        ] as $tab)
        <button
            @click="activeTab = '{{ $tab['id'] }}'"
            :class="activeTab === '{{ $tab['id'] }}' ? 'bg-[#ff8d4d] border-[#262626]' : 'bg-white border-[#262626] hover:bg-[#ffefe5]'"
            class="border-2 font-['Outfit'] font-medium text-[#262626] text-[14px] md:text-[16px] px-[16px] md:px-[24px] py-[10px] md:py-[12px] rounded-[8px] transition-colors">
            {{ $tab['label'] }}
        </button>
        @endforeach

        {{-- Kegiatan Belajar --}}
        <div x-show="activeTab === 'belajar'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @foreach(['kelas.jpg','suasana-kelas.jpg','suasana-kelas-2.jpg','tarbiah.jpg','tarbiah-2.jpg','upacara.jpg'] as $photo)
                    <div class="bg-[#ffdecc] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('build/assets/pondok/' . $photo) }}" alt="Kegiatan Belajar" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Suasana belajar yang kondusif dan penuh semangat — santri ditempa dengan disiplin, ketelitian, dan rasa cinta terhadap ilmu di setiap sesi pembelajaran.
                </p>
            </div>
        </div>

        {{-- Tahfidz & Taklim --}}
        <div x-show="activeTab === 'tahfidz'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @foreach(['halaqah-tahfidz.jpg','halaqah-tahfidz-2.jpg','taklim-kitab-kuning.jpg','taklim-kitab-kuning-2.jpg','taklim-kitab-kuning-3.jpg','masjid.jpg'] as $photo)
                    <div class="bg-[#cce8ff] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('build/assets/pondok/' . $photo) }}" alt="Tahfidz & Taklim" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Program halaqah tahfidz dan taklim kitab kuning berjalan secara intensif, membimbing santri menghafal Al-Qur'an dan memperdalam ilmu agama dari sumber-sumber otentik.
                </p>
            </div>
        </div>

        {{-- Ekstrakurikuler --}}
        <div x-show="activeTab === 'eskul'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @foreach(['eskul-futsal.jpg','eskul-takraw.jpg','eskul-takraw-2.jpg','eskul-volly.jpg','eskul-keterampilan-dakwah.jpg','pidato-3-bahasa.jpg'] as $photo)
                    <div class="bg-[#ccffe8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('build/assets/pondok/' . $photo) }}" alt="Ekstrakurikuler" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Beragam kegiatan ekstrakurikuler tersedia untuk mengembangkan potensi santri — mulai dari olahraga (futsal, takraw, voli), keterampilan dakwah, hingga pidato tiga bahasa.
                </p>
            </div>
        </div>

        {{-- Fasilitas --}}
        <div x-show="activeTab === 'fasilitas'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @foreach(['asrama.jpg','masjid-2.jpg','gazebo.jpg','kantor.jpg','rumah-tamu.jpg','uks.jpg'] as $photo)
                    <div class="bg-[#fdf4e8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('build/assets/pondok/' . $photo) }}" alt="Fasilitas Pondok" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Fasilitas pondok yang lengkap dan nyaman meliputi asrama, masjid, gazebo, kantor, rumah tamu, serta UKS — semua dirancang untuk menunjang kehidupan dan pembelajaran santri secara optimal.
                </p>
            </div>
        </div>

        {{-- Kegiatan Lainnya --}}
        <div x-show="activeTab === 'kegiatan'" class="w-full mt-[10px]">
            <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[30px] p-[20px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-[14px] md:gap-[20px]">
                    @foreach(['leadership.jpg','leadership-2.jpg','leadership-3.jpg','upacara-2.jpg','rumah-tamu-2.jpg','masjid.jpg'] as $photo)
                    <div class="bg-[#f4e8fd] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[140px] md:h-[200px] xl:h-[240px]">
                        <img src="{{ asset('build/assets/pondok/' . $photo) }}" alt="Kegiatan Lainnya" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[15px] md:text-[18px] leading-[1.5]">
                    Berbagai kegiatan pembinaan karakter dan kepemimpinan turut memperkaya pengalaman santri — dari pelatihan leadership, upacara, hingga kegiatan penyambutan tamu dan silaturahmi.
                </p>
            </div>
        </div>
    </div>
</section>
