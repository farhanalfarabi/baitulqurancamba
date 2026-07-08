{{-- Location Map Section --}}
<section class="w-full flex flex-col gap-[30px] md:gap-[40px] py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Lokasi Pondok</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Temukan Kami di Sini</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Pondok Pesantren Tahfizh Baitul Qur'an Camba berlokasi di Kecamatan Camba, Kabupaten Maros, Sulawesi Selatan.
        </p>
    </div>

    <div data-aos="fade-up" data-aos-delay="100" class="flex flex-col lg:flex-row gap-[20px] md:gap-[30px] w-full">
        {{-- Map Embed --}}
        <div class="flex-1 border-2 border-[#262626] rounded-[12px] overflow-hidden shadow-[4px_4px_0px_#262626] min-h-[400px] md:min-h-[480px]">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3973.2!2d119.846567!3d-4.91386!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xfd0aab05bfcf566d!2sPondok+Pesantren+Tahfizh+Baitul+Qur%27an+Camba!5e0!3m2!1sid!2sid!4v1!5m2!1sid!2sid&cid=18223465136188456557"
                width="100%"
                height="100%"
                style="border:0; min-height: 480px;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi Pondok Pesantren Tahfizh Baitul Qur'an Camba"
            ></iframe>
        </div>

        {{-- Info Card --}}
        <div class="bg-white border-2 border-[#262626] flex flex-col gap-[24px] p-[30px] md:p-[40px] rounded-[12px] shadow-[4px_4px_0px_#262626] lg:w-[380px] xl:w-[420px]">
            <div class="bg-[#ff8d4d] border-2 border-[#262626] flex items-center justify-center p-[16px] rounded-[12px] w-fit text-[32px]">
                🕌
            </div>
            <div class="flex flex-col gap-[8px]">
                <h3 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[22px] md:text-[26px] leading-[1.3]">Baitul Qur'an Camba</h3>
                <p class="font-['Outfit'] font-medium text-[#ff8d4d] text-[14px] leading-[1.5]">Pondok Pesantren Tahfizh</p>
            </div>
            <div class="flex flex-col gap-[16px]">
                {{-- Alamat --}}
                <div class="flex gap-[12px] items-start">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[8px] shrink-0 mt-[2px]">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#333] text-[14px] md:text-[15px] leading-[1.6]">Jumpulu, Link. Mallisu, Kelurahan Cempaniga, Kecamatan Camba, Kabupaten Maros, Sulawesi Selatan</p>
                </div>
                {{-- Telepon --}}
                <div class="flex gap-[12px] items-center">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[8px] shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <a href="tel:082124880061" class="font-['Outfit'] font-medium text-[#333] text-[14px] md:text-[15px] hover:text-[#ff8d4d] transition-colors">082124880061</a>
                </div>
                {{-- Email --}}
                <div class="flex gap-[12px] items-center">
                    <div class="bg-[#fff5f0] border-2 border-[#262626] flex items-center justify-center p-[8px] rounded-[8px] shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="font-['Outfit'] font-medium text-[#333] text-[14px] md:text-[15px] break-all">ponpestahfizhbaitulqurancamba@gmail.com</p>
                </div>
            </div>
            <a
                href="https://www.google.com/maps?ll=-4.91386,119.846567&z=14&t=m&hl=id-ID&gl=US&mapclient=embed&cid=18223465136188456557"
                target="_blank"
                class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[15px] px-[24px] py-[12px] rounded-[8px] shadow-[4px_4px_0px_#262626] text-center hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all"
            >
                Buka di Google Maps
            </a>
        </div>
    </div>
</section>
