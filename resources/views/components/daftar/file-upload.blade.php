@props([
    'name',
    'label',
    'accept',
    'hint' => 'Klik untuk upload file',
    'required' => false,
])

<div class="flex flex-col gap-[8px]">
    <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[17px] leading-[1.5]">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    {{-- Dropzone (empty state) --}}
    <label x-show="!files.{{ $name }}"
        class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] md:p-[24px] flex flex-col items-center gap-[10px] cursor-pointer hover:border-primary hover:bg-primary-wash transition-colors group">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-[32px] h-[32px] text-[#59595a] group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
        </svg>
        <span class="font-['Outfit'] font-medium text-[#59595a] text-[14px] text-center group-hover:text-primary transition-colors">{{ $hint }}</span>
        <input type="file" name="{{ $name }}" x-ref="{{ $name }}" accept="{{ $accept }}" class="sr-only" @required($required) @change="handleFile($event, '{{ $name }}')">
    </label>

    {{-- Preview (filled state) --}}
    <div x-show="files.{{ $name }}" x-cloak
        class="bg-[#fffcfa] border-2 border-[#262626] rounded-[8px] p-[14px] md:p-[16px] flex items-center gap-[14px]">
        <template x-if="files.{{ $name }}?.isImage">
            <img :src="files.{{ $name }}.url" class="w-[56px] h-[56px] object-cover rounded-[6px] border-2 border-[#262626] shrink-0" alt="Preview {{ $label }}">
        </template>
        <template x-if="files.{{ $name }} && !files.{{ $name }}.isImage">
            <div class="w-[56px] h-[56px] rounded-[6px] border-2 border-[#262626] bg-primary-wash flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[26px] h-[26px] text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
            </div>
        </template>
        <div class="flex flex-col gap-[2px] min-w-0 flex-1">
            <p class="font-['Outfit'] font-semibold text-[#262626] text-[14px] md:text-[15px] truncate" x-text="files.{{ $name }}?.name"></p>
            <p class="font-['Outfit'] font-medium text-[#59595a] text-[12px] md:text-[13px]" x-text="formatFileSize(files.{{ $name }}?.size)"></p>
        </div>
        <button type="button" @click="removeFile('{{ $name }}')"
            class="w-[32px] h-[32px] rounded-[6px] border-2 border-[#262626] bg-white flex items-center justify-center shrink-0 hover:bg-red-50 transition-colors" aria-label="Hapus {{ $label }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px] text-[#262626]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>
