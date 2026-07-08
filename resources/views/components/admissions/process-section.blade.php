{{-- Admission Process Steps Section --}}
<section id="proses-pendaftaran" class="w-full flex flex-col gap-[40px] md:gap-[60px] items-start py-[60px] md:py-[100px]">
    <div class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Proses Pendaftaran</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Cara Mendaftar</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Proses pendaftaran di Pondok Pesantren Tahfizh Baitul Qur'an Camba dirancang sederhana dan terbuka. Ikuti langkah-langkah berikut untuk memulai perjalanan pendidikan putra-putri Anda bersama kami.
        </p>
    </div>

    <div class="flex flex-col gap-[20px] md:gap-[24px] w-full">
        @foreach([
            [
                'step'  => '01',
                'title' => 'Hubungi Pondok',
                'desc'  => 'Hubungi kami melalui WhatsApp di 082124880061 atau isi formulir kontak di halaman Hubungi Kami untuk menyatakan minat Anda mendaftarkan putra/putri ke pondok kami.',
                'bg'    => 'bg-[#ffdecc]',
            ],
            [
                'step'  => '02',
                'title' => 'Kunjungan & Observasi',
                'desc'  => 'Kami mengundang Anda untuk mengunjungi pondok secara langsung, melihat fasilitas, bertemu pengasuh, dan mendapatkan gambaran nyata suasana kehidupan santri di Baitul Qur\'an Camba.',
                'bg'    => 'bg-[#cce8ff]',
            ],
            [
                'step'  => '03',
                'title' => 'Pengisian Formulir',
                'desc'  => 'Lengkapi formulir pendaftaran dan siapkan dokumen yang diperlukan, termasuk akta kelahiran, ijazah terakhir, dan pas foto calon santri.',
                'bg'    => 'bg-[#ccffe8]',
            ],
            [
                'step'  => '04',
                'title' => 'Wawancara & Seleksi',
                'desc'  => 'Calon santri dan wali santri akan mengikuti sesi wawancara singkat bersama pihak pondok untuk mengenal lebih jauh motivasi dan kesiapan calon santri.',
                'bg'    => 'bg-[#fdf4e8]',
            ],
            [
                'step'  => '05',
                'title' => 'Konfirmasi & Registrasi',
                'desc'  => 'Setelah diterima, wali santri melakukan konfirmasi kehadiran dan menyelesaikan proses administrasi. Calon santri siap memulai perjalanan bersama Baitul Qur\'an Camba.',
                'bg'    => 'bg-[#f4e8fd]',
            ],
        ] as $step)
        <div class="bg-white border-2 border-[#262626] flex flex-col md:flex-row gap-[20px] md:gap-[30px] items-start p-[24px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626]">
            <div class="{{ $step['bg'] }} border-2 border-[#262626] flex items-center justify-center px-[20px] py-[14px] rounded-[10px] shrink-0">
                <span class="font-['Raleway'] font-extrabold text-[#262626] text-[28px] md:text-[32px] leading-none">{{ $step['step'] }}</span>
            </div>
            <div class="flex flex-col gap-[10px] flex-1">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] md:text-[24px] leading-[1.3]">{{ $step['title'] }}</h3>
                <p class="font-['Outfit'] font-medium text-[#333] text-[15px] md:text-[18px] leading-[1.6]">{{ $step['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="bg-primary-tint border-2 border-[#262626] flex flex-col md:flex-row items-center justify-between gap-[24px] p-[30px] md:p-[50px] rounded-[12px] shadow-[4px_4px_0px_#262626] w-full">
        <div class="flex flex-col gap-[10px]">
            <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[24px] md:text-[32px] leading-[1.3] text-center md:text-left">Siap Mendaftar?</h3>
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[18px] leading-[1.5] text-center md:text-left">Mulai perjalanan santri bersama Baitul Qur'an Camba sekarang.</p>
        </div>
        <a href="/contact" class="bg-primary border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[16px] md:text-[18px] px-[40px] py-[16px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center whitespace-nowrap hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all shrink-0">
            Daftar Sekarang
        </a>
    </div>
</section>
