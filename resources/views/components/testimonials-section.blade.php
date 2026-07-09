@props(['testimoni'])

{{-- Testimonials Section --}}
<section class="w-full flex flex-col gap-[40px] md:gap-[60px] items-center py-[60px] md:py-[100px]">
    <div data-aos="fade-up" class="flex flex-col gap-[10px] md:gap-[20px] items-center w-full">
        <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5] whitespace-nowrap">Kata Mereka 🤗</p>
        </div>
        <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[38px] md:text-[48px] xl:text-[58px] leading-[1.3] text-center">Testimoni Wali Santri</h2>
        <p class="font-['Outfit'] font-medium text-[#333] text-[16px] leading-[1.5] text-center max-w-[700px]">
            Kepercayaan wali santri adalah cerminan nyata dari kualitas pembinaan dan pendidikan yang kami berikan di Pondok Pesantren Tahfizh Baitul Qur'an Camba.
        </p>
    </div>

    <div class="flex flex-col md:flex-row gap-[20px] md:gap-[30px] lg:gap-[50px] items-stretch w-full">
        @forelse($testimoni as $i => $t)
        <div data-aos="fade-up" data-aos-delay="{{ $i * 120 }}"
             class="card-hover bg-white border-2 border-[#262626] flex flex-col gap-[24px] md:gap-[30px] p-[24px] md:p-[40px] rounded-[12px] flex-1 shadow-[4px_4px_0px_#262626]">
            <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5] flex-1">"{{ $t->isi }}"</p>
            <div class="flex items-center gap-[14px]">
                <div class="bg-[#ffdecc] border-2 border-[#262626] flex items-center justify-center rounded-full size-[48px] shrink-0 overflow-hidden">
                    <img src="{{ asset($t->avatar) }}" alt="{{ $t->nama }}" class="w-full h-full object-cover">
                </div>
                <div class="flex flex-col gap-[2px]">
                    <p class="font-['Outfit'] font-semibold text-[#262626] text-[18px] md:text-[20px] leading-[1.5]">{{ $t->nama }}</p>
                    <p class="font-['Outfit'] font-medium text-[#4c4c4d] text-[13px] md:text-[16px] leading-[1.5]">{{ $t->peran }}</p>
                </div>
            </div>
        </div>
        @empty
        <p class="font-['Outfit'] font-medium text-[#888] text-[16px] text-center w-full">Belum ada testimoni.</p>
        @endforelse
    </div>
</section>
