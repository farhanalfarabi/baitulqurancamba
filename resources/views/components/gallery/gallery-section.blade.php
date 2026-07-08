{{-- Gallery Section: Per-tahun dengan lightbox modern --}}
<section class="w-full flex flex-col gap-[60px] md:gap-[80px] py-[60px] md:py-[100px]"
    x-data="{
        lightbox: false,
        current: '',
        currentIndex: 0,
        photos: [],
        openLightbox(src, photos, index) {
            this.current = src;
            this.photos = photos;
            this.currentIndex = index;
            this.lightbox = true;
            document.body.style.overflow = 'hidden';
        },
        closeLightbox() {
            this.lightbox = false;
            document.body.style.overflow = '';
        },
        prev() {
            this.currentIndex = (this.currentIndex - 1 + this.photos.length) % this.photos.length;
            this.current = this.photos[this.currentIndex];
        },
        next() {
            this.currentIndex = (this.currentIndex + 1) % this.photos.length;
            this.current = this.photos[this.currentIndex];
        }
    }"
    @keydown.escape.window="closeLightbox()"
    @keydown.arrowleft.window="if(lightbox) prev()"
    @keydown.arrowright.window="if(lightbox) next()"
>

    {{-- ============ TAHUN 2025 ============ --}}
    @php
    $galeri2025 = [
        ['src' => 'images/pondok/galeri-2025/1.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/2.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/3.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/4.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/5.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/6.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/7.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/8.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/9.jpg',   'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/10.jpg',  'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/11.jpg',  'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/12.jpg',  'alt' => 'Kegiatan 2025'],
        ['src' => 'images/pondok/galeri-2025/IMG-20250319-WA0132.jpg', 'alt' => 'Kegiatan 2025'],
    ];
    $urls2025 = array_map(fn($p) => asset($p['src']), $galeri2025);
    @endphp

    <div class="flex flex-col gap-[30px] md:gap-[40px]">
        {{-- Year Header --}}
        <div class="flex items-center gap-[20px]">
            <div class="bg-primary border-2 border-[#262626] px-[20px] py-[10px] rounded-[8px] shadow-[4px_4px_0px_#262626]">
                <span class="font-['Raleway'] font-extrabold text-white text-[28px] md:text-[36px] leading-none">2025</span>
            </div>
            <div class="flex-1 h-[2px] bg-[#262626]"></div>
            <span class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] whitespace-nowrap">{{ count($galeri2025) }} foto</span>
        </div>

        {{-- Masonry-style Grid --}}
        <div class="columns-2 md:columns-3 xl:columns-4 gap-[12px] md:gap-[16px] space-y-[12px] md:space-y-[16px]">
            @foreach($galeri2025 as $i => $photo)
            <div
                class="break-inside-avoid cursor-pointer group relative overflow-hidden rounded-[10px] border-2 border-[#262626] shadow-[3px_3px_0px_#262626] hover:shadow-[5px_5px_0px_#262626] hover:-translate-x-[1px] hover:-translate-y-[1px] transition-all duration-200"
                @click="openLightbox('{{ asset($photo['src']) }}', {{ json_encode($urls2025) }}, {{ $i }})"
            >
                <img
                    src="{{ asset($photo['src']) }}"
                    alt="{{ $photo['alt'] }}"
                    class="w-full h-auto object-cover block group-hover:scale-105 transition-transform duration-300"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-[#262626] opacity-0 group-hover:opacity-20 transition-opacity duration-200"></div>
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                    <div class="bg-white border-2 border-[#262626] rounded-full p-[10px] shadow-[2px_2px_0px_#262626]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ============ TAHUN 2024 — Foto Umum Pondok ============ --}}
    @php
    $galeri2024 = [
        ['src' => 'images/pondok/halaqah-tahfidz.jpg',       'alt' => 'Halaqah Tahfidz'],
        ['src' => 'images/pondok/halaqah-tahfidz-2.jpg',     'alt' => 'Halaqah Tahfidz'],
        ['src' => 'images/pondok/taklim-kitab-kuning.jpg',   'alt' => 'Taklim Kitab Kuning'],
        ['src' => 'images/pondok/taklim-kitab-kuning-2.jpg', 'alt' => 'Taklim Kitab Kuning'],
        ['src' => 'images/pondok/taklim-kitab-kuning-3.jpg', 'alt' => 'Taklim Kitab Kuning'],
        ['src' => 'images/pondok/kelas.jpg',                 'alt' => 'Suasana Kelas'],
        ['src' => 'images/pondok/suasana-kelas.jpg',         'alt' => 'Suasana Kelas'],
        ['src' => 'images/pondok/suasana-kelas-2.jpg',       'alt' => 'Suasana Kelas'],
        ['src' => 'images/pondok/tarbiah.jpg',               'alt' => 'Kegiatan Tarbiah'],
        ['src' => 'images/pondok/tarbiah-2.jpg',             'alt' => 'Kegiatan Tarbiah'],
        ['src' => 'images/pondok/leadership.jpg',            'alt' => 'Pelatihan Leadership'],
        ['src' => 'images/pondok/leadership-2.jpg',          'alt' => 'Pelatihan Leadership'],
        ['src' => 'images/pondok/leadership-3.jpg',          'alt' => 'Pelatihan Leadership'],
        ['src' => 'images/pondok/upacara.jpg',               'alt' => 'Upacara'],
        ['src' => 'images/pondok/upacara-2.jpg',             'alt' => 'Upacara'],
        ['src' => 'images/pondok/pidato-3-bahasa.jpg',       'alt' => 'Pidato 3 Bahasa'],
        ['src' => 'images/pondok/eskul-futsal.jpg',          'alt' => 'Eskul Futsal'],
        ['src' => 'images/pondok/eskul-takraw.jpg',          'alt' => 'Eskul Takraw'],
        ['src' => 'images/pondok/eskul-takraw-2.jpg',        'alt' => 'Eskul Takraw'],
        ['src' => 'images/pondok/eskul-volly.jpg',           'alt' => 'Eskul Voli'],
        ['src' => 'images/pondok/eskul-keterampilan-dakwah.jpg', 'alt' => 'Keterampilan Dakwah'],
        ['src' => 'images/pondok/masjid.jpg',                'alt' => 'Masjid'],
        ['src' => 'images/pondok/masjid-2.jpg',              'alt' => 'Masjid'],
        ['src' => 'images/pondok/asrama.jpg',                'alt' => 'Asrama'],
        ['src' => 'images/pondok/gazebo.jpg',                'alt' => 'Gazebo'],
        ['src' => 'images/pondok/kantor.jpg',                'alt' => 'Kantor'],
        ['src' => 'images/pondok/rumah-tamu.jpg',            'alt' => 'Rumah Tamu'],
        ['src' => 'images/pondok/rumah-tamu-2.jpg',          'alt' => 'Rumah Tamu'],
    ];
    $urls2024 = array_map(fn($p) => asset($p['src']), $galeri2024);
    @endphp

    <div class="flex flex-col gap-[30px] md:gap-[40px]">
        {{-- Year Header --}}
        <div class="flex items-center gap-[20px]">
            <div class="bg-white border-2 border-[#262626] px-[20px] py-[10px] rounded-[8px] shadow-[4px_4px_0px_#262626]">
                <span class="font-['Raleway'] font-extrabold text-[#262626] text-[28px] md:text-[36px] leading-none">2024</span>
            </div>
            <div class="flex-1 h-[2px] bg-[#262626]"></div>
            <span class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] whitespace-nowrap">{{ count($galeri2024) }} foto</span>
        </div>

        {{-- Masonry-style Grid --}}
        <div class="columns-2 md:columns-3 xl:columns-4 gap-[12px] md:gap-[16px] space-y-[12px] md:space-y-[16px]">
            @foreach($galeri2024 as $i => $photo)
            <div
                class="break-inside-avoid cursor-pointer group relative overflow-hidden rounded-[10px] border-2 border-[#262626] shadow-[3px_3px_0px_#262626] hover:shadow-[5px_5px_0px_#262626] hover:-translate-x-[1px] hover:-translate-y-[1px] transition-all duration-200"
                @click="openLightbox('{{ asset($photo['src']) }}', {{ json_encode($urls2024) }}, {{ $i }})"
            >
                <img
                    src="{{ asset($photo['src']) }}"
                    alt="{{ $photo['alt'] }}"
                    class="w-full h-auto object-cover block group-hover:scale-105 transition-transform duration-300"
                    loading="lazy"
                >
                <div class="absolute inset-0 bg-[#262626] opacity-0 group-hover:opacity-20 transition-opacity duration-200"></div>
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                    <div class="bg-white border-2 border-[#262626] rounded-full p-[10px] shadow-[2px_2px_0px_#262626]">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ============ LIGHTBOX ============ --}}
    <div
        x-show="lightbox"
        x-transition:enter="transition duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 md:p-8"
        style="display:none"
        @click.self="closeLightbox()"
    >
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-[#1a1a1a]/90 backdrop-blur-sm"></div>

        {{-- Content --}}
        <div class="relative z-10 flex items-center gap-4 w-full max-w-5xl">

            {{-- Prev --}}
            <button
                @click="prev()"
                class="shrink-0 bg-white border-2 border-[#262626] rounded-full p-3 shadow-[3px_3px_0px_#262626] hover:bg-primary-tint transition-colors"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5" stroke-linecap="round"><path d="M15 18l-6-6 6-6"/></svg>
            </button>

            {{-- Image --}}
            <div class="flex-1 flex flex-col items-center gap-3">
                <div class="border-2 border-[#262626] rounded-[12px] overflow-hidden shadow-[6px_6px_0px_#262626] bg-white max-h-[75vh] flex items-center justify-center">
                    <img
                        :src="current"
                        alt="Foto galeri"
                        class="max-h-[75vh] max-w-full object-contain block"
                    >
                </div>
                {{-- Counter --}}
                <div class="bg-white border-2 border-[#262626] px-4 py-1.5 rounded-full shadow-[2px_2px_0px_#262626]">
                    <span class="font-['Outfit'] font-semibold text-[#262626] text-sm" x-text="(currentIndex + 1) + ' / ' + photos.length"></span>
                </div>
            </div>

            {{-- Next --}}
            <button
                @click="next()"
                class="shrink-0 bg-white border-2 border-[#262626] rounded-full p-3 shadow-[3px_3px_0px_#262626] hover:bg-primary-tint transition-colors"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5" stroke-linecap="round"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>

        {{-- Close --}}
        <button
            @click="closeLightbox()"
            class="absolute top-4 right-4 bg-white border-2 border-[#262626] rounded-full p-2 shadow-[3px_3px_0px_#262626] hover:bg-primary-tint transition-colors z-20"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2.5" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    </div>

</section>
