@extends('admin.layouts.app')

@section('title', 'Tambah Santri')
@section('breadcrumb', 'Input data santri baru')

@section('content')

<a href="/admin/santri" class="inline-flex items-center gap-[6px] bg-white border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[13px] px-[14px] py-[8px] rounded-[8px] shadow-[2px_2px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[1px_1px_0px_#262626] transition-all mb-[20px]">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
    </svg>
    Kembali
</a>

<div class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[4px_4px_0px_#262626] p-[24px] md:p-[32px] max-w-[720px]">
    <h2 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[20px] mb-[24px]">Data Santri Baru</h2>
    <form class="flex flex-col gap-[20px]">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-[16px]">
            <div class="md:col-span-2 flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" required placeholder="Nama lengkap santri"
                    class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#aaa] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors">
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Jenjang <span class="text-red-500">*</span></label>
                <select required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option value="" disabled selected>-- Pilih Jenjang --</option>
                    <option>SMP</option>
                    <option>SMA</option>
                </select>
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Program <span class="text-red-500">*</span></label>
                <select required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option value="" disabled selected>-- Pilih Program --</option>
                    <option>Tahfizh Intensif</option>
                    <option>Tahfizh Regular</option>
                    <option>Tahsin</option>
                    <option>Takhassus</option>
                </select>
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Tahun Masuk <span class="text-red-500">*</span></label>
                <select required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option value="" disabled selected>-- Pilih Tahun --</option>
                    <option>2025/2026</option>
                    <option>2024/2025</option>
                    <option>2023/2024</option>
                    <option>2022/2023</option>
                </select>
            </div>
            <div class="flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Status <span class="text-red-500">*</span></label>
                <select required class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] text-[14px] p-[12px] rounded-[8px] focus:outline-none focus:border-[#1a5c2e] transition-colors appearance-none">
                    <option>Aktif</option>
                    <option>Alumni</option>
                </select>
            </div>
            <div class="md:col-span-2 flex flex-col gap-[6px]">
                <label class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[13px]">Foto Santri</label>
                <label for="foto-santri" class="bg-[#fffcfa] border-2 border-dashed border-[#262626] rounded-[8px] p-[20px] flex flex-col items-center gap-[8px] cursor-pointer hover:border-[#1a5c2e] hover:bg-[#f0fff4] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[28px] h-[28px] text-[#aaa]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span class="font-['Outfit'] font-medium text-[#888] text-[13px]">Klik untuk upload foto</span>
                    <input id="foto-santri" type="file" accept=".jpg,.jpeg,.png" class="hidden">
                </label>
            </div>
        </div>
        <div class="flex gap-[12px] pt-[8px] border-t-2 border-[#eee]">
            <button type="submit"
                class="bg-[#1a5c2e] border-2 border-[#262626] font-['Outfit'] font-semibold text-white text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Simpan Data
            </button>
            <a href="/admin/santri"
               class="bg-[#f5f5f5] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[14px] px-[24px] py-[11px] rounded-[8px] shadow-[3px_3px_0px_#262626] hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0px_#262626] transition-all">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
