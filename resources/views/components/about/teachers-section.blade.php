{{-- Our Team Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    {{-- Section Header --}}
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Pengurus Pondok</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Tim Kami</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Para pengurus Pondok Pesantren Tahfizh Baitul Qur'an Camba yang berdedikasi membimbing dan mendidik santri menuju generasi Qur'ani.
        </p>
    </div>

    {{-- Team Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-[20px] md:gap-[30px] w-full">
        @foreach([
            [
                'name'   => 'Ardiansyah, S.Pd.',
                'role'   => 'Pimpinan Umum Pondok Ikhwan dan Akhwat',
                'degree' => 'Sarjana Pendidikan',
                'desc'   => 'Memimpin seluruh kegiatan operasional pondok pesantren, memastikan visi dan misi lembaga terlaksana dengan baik di lingkungan ikhwan maupun akhwat.',
                'bg'     => 'bg-[#ffdecc]',
                'gender' => 'ikhwan',
            ],
            [
                'name'   => 'Muhammad Abdurrahman',
                'role'   => 'Penanggung Jawab Pesantren Ikhwan',
                'degree' => 'Pengasuh Santri Ikhwan',
                'desc'   => 'Bertanggung jawab atas pembinaan, pengembangan, dan kegiatan harian santri ikhwan, serta memastikan lingkungan pesantren yang kondusif dan islami.',
                'bg'     => 'bg-[#cce8ff]',
                'gender' => 'ikhwan',
            ],
            [
                'name'   => 'Aisyah Abdurrahman',
                'role'   => 'Penanggung Jawab Pesantren Akhwat',
                'degree' => 'Pengasuh Santri Akhwat',
                'desc'   => 'Membimbing dan mengawasi seluruh kegiatan santri akhwat, menjaga lingkungan pesantren yang aman, nyaman, dan penuh nilai-nilai keislaman.',
                'bg'     => 'bg-[#ccffe8]',
                'gender' => 'akhwat',
            ],
            [
                'name'   => 'Ridwan, S.Pd.I',
                'role'   => 'Kepala Sekolah Ulya',
                'degree' => 'Sarjana Pendidikan Islam',
                'desc'   => 'Mengelola dan mengembangkan kurikulum tingkat Ulya (SMA), memastikan kualitas pendidikan formal dan keagamaan berjalan seimbang dan optimal.',
                'bg'     => 'bg-[#fdf4e8]',
                'gender' => 'ikhwan',
            ],
            [
                'name'   => 'Sumarni, S.Pd.',
                'role'   => 'Kepala Sekolah Wustha',
                'degree' => 'Sarjana Pendidikan',
                'desc'   => 'Memimpin program pendidikan tingkat Wustha (SMP), membina santri dengan pendekatan yang integratif antara ilmu umum dan pendidikan tahfizh Al-Qur\'an.',
                'bg'     => 'bg-[#f4e8fd]',
                'gender' => 'akhwat',
            ],
        ] as $teacher)
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[20px] md:gap-[24px] p-[24px] md:p-[30px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            {{-- Avatar --}}
            <div class="{{ $teacher['bg'] }} border-2 border-[#262626] rounded-[12px] overflow-hidden h-[220px] md:h-[260px]">
                <img
                    src="{{ asset($teacher['gender'] === 'akhwat' ? 'build/assets/akhwat.png' : 'build/assets/ikhwan.png') }}"
                    alt="{{ $teacher['name'] }}"
                    class="w-full h-full object-contain object-center"
                >
            </div>
            {{-- Info --}}
            <div class="flex flex-col gap-[8px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[22px] leading-[1.3]">{{ $teacher['name'] }}</h3>
                <p class="font-['Outfit'] font-semibold text-[#ff8d4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $teacher['role'] }}</p>
                <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px] md:text-[14px] leading-[1.5] italic">{{ $teacher['degree'] }}</p>
            </div>
            <hr class="border-[#e5e5e5] border-t">
            <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[14px] md:text-[16px] leading-[1.5]">{{ $teacher['desc'] }}</p>
        </div>
        @endforeach
    </div>
</section>
