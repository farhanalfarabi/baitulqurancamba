{{-- Global Alert/Confirm Dialog — put once per page, trigger via window.confirmDialog() / window.alertDialog() --}}
<div
    x-data="{
        open: false,
        id: null,
        type: 'confirm',
        variant: 'danger',
        title: '',
        message: '',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        resolve(value) {
            this.open = false;
            window.dispatchEvent(new CustomEvent('app-dialog:resolved', { detail: { id: this.id, value } }));
        }
    }"
    @app-dialog:show.window="
        id = $event.detail.id;
        type = $event.detail.type;
        variant = $event.detail.variant;
        title = $event.detail.title;
        message = $event.detail.message;
        confirmText = $event.detail.confirmText;
        cancelText = $event.detail.cancelText;
        open = true;
    "
    @keydown.escape.window="if (open) resolve(false)"
    x-show="open"
    x-cloak
    x-transition:enter="transition duration-200 ease-out"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition duration-150 ease-in"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    style="display:none"
    @click.self="resolve(false)"
    role="dialog"
    aria-modal="true"
    aria-labelledby="app-dialog-title"
    aria-describedby="app-dialog-message"
    x-trap.noscroll="open"
>
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-[#1a1a1a]/60 backdrop-blur-sm"></div>

    {{-- Dialog Card --}}
    <div
        x-show="open"
        x-transition:enter="transition duration-200 ease-out"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        class="relative z-10 bg-white border-2 border-[#262626] rounded-[14px] shadow-[6px_6px_0px_#262626] w-full max-w-[420px] p-[28px] flex flex-col gap-[20px]"
    >
        {{-- Icon --}}
        <div :class="variant === 'danger' ? 'bg-[#ffe4e4]' : 'bg-[#d4f5e2]'"
            class="border-2 border-[#262626] rounded-full w-[56px] h-[56px] flex items-center justify-center shadow-[3px_3px_0px_#262626]">
            <svg x-show="variant === 'danger'" class="w-[26px] h-[26px] text-[#c53030]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <svg x-show="variant !== 'danger'" class="w-[26px] h-[26px] text-[#1a7a45]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        {{-- Text --}}
        <div class="flex flex-col gap-[6px]">
            <h3 id="app-dialog-title" class="font-['Raleway'] font-bold text-[#262626] text-[18px] leading-[1.3]" x-text="title"></h3>
            <p id="app-dialog-message" class="font-['Outfit'] font-medium text-[#59595a] text-[14px] leading-[1.5]" x-text="message"></p>
        </div>

        {{-- Actions --}}
        <div class="flex gap-[10px] justify-end">
            <button type="button" x-show="type === 'confirm'" @click="resolve(false)"
                class="bg-white border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[13px] px-[18px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all"
                x-text="cancelText"></button>
            <button type="button" @click="resolve(true)"
                :class="variant === 'danger' ? 'bg-[#c53030]' : 'bg-primary'"
                class="border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[13px] px-[18px] py-[10px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all"
                x-text="confirmText"></button>
        </div>
    </div>
</div>
