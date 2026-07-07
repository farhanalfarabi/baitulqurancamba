{{-- About Hero Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col md:flex-row gap-[40px] lg:gap-[80px] items-center w-full">
        {{-- Image Grid --}}
        <div class="w-full md:flex-1 grid grid-cols-2 gap-[14px] md:gap-[20px] shrink-0">
            <div
                class="bg-[#ffbe99] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('build/assets/pondok/masjid.jpg') }}" alt="Masjid Baitul Qur'an Camba" class="w-full h-full object-cover">
            </div>
            <div
                class="bg-[#cce8ff] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('build/assets/pondok/halaqah-tahfidz.jpg') }}" alt="Halaqah Tahfidz" class="w-full h-full object-cover">
            </div>
            <div
                class="bg-[#ccffe8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('build/assets/pondok/suasana-kelas.jpg') }}" alt="Suasana Kelas" class="w-full h-full object-cover">
            </div>
            <div
                class="bg-[#fdf4e8] border-2 border-[#262626] rounded-[12px] overflow-hidden h-[200px] md:h-[280px] xl:h-[320px]">
                <img src="{{ asset('build/assets/pondok/asrama.jpg') }}" alt="Asrama Santri" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Text Content --}}
        <div class="w-full md:flex-1 flex flex-col gap-[24px] md:gap-[30px] items-start">
            <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Profil Pondok Pesantren</p>
            </div>
            <h1
                class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3]">
                Profil Pondok Pesantren Tahfizh
                <span class="text-[#ff8d4d]">Baitul Qur'an Camba</span>
            </h1>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                Pondok Pesantren Tahfizh Baitul Qur'an Camba adalah lembaga pendidikan untuk siswa lulusan sekolah dasar (SD) dan sekolah menengah pertama (SMP) yang sudah resmi memiliki izin operasional sekolah dan memperoleh kewenangan untuk menerbitkan surat keterangan pendidikan resmi seperti ijazah.
            </p>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5]">
                Berdiri sejak tahun 2016, Pondok Pesantren Tahfizh Baitul Qur'an Camba berlandaskan Al-Qur'an dan As-Sunnah, dengan fokus mencetak generasi muhaffizh dan muballigh yang tidak hanya menguasai ilmu agama, tetapi juga mujahid yang mengamalkan dan menyebarkan nilai-nilai Islam dalam kehidupan sehari-hari.
            </p>
            <div class="flex flex-col sm:flex-row gap-[16px] w-full md:w-auto">
                <a href="/academics"
                    class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Lihat Program
                </a>
                <a href="/contact"
                    class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[30px] py-[14px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>
