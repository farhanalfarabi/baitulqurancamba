{{-- Top Banner: responsive admission strip, sourced from active Pengumuman --}}
@if($items->isNotEmpty())
<div data-aos="fade-down" id="top-banner-rotator" data-items="{{ $items->values()->toJson() }}"
     class="bg-primary border-2 border-[#262626] border-solid flex gap-[14px] items-center justify-center overflow-hidden py-[14px] sm:py-[10px] relative rounded-[8px] w-full">
    <p data-announcement-text class="font-['Outfit'] font-medium text-white text-[20px] sm:text-[14px] leading-[1.5] text-center">
        {{ $items->first() }}
    </p>
    <div class="shrink-0 size-[30px] sm:size-[22px]">
        <svg viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg" class="size-full">
            <path d="M15 3L18.09 9.26L25 10.27L20 15.14L21.18 22.02L15 18.77L8.82 22.02L10 15.14L5 10.27L11.91 9.26L15 3Z" fill="#FF8D4D" stroke="#262626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</div>
@endif
