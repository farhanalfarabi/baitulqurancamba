<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academics – Little Learners Academy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fff5f0] min-h-screen">

    <div class="max-w-[1820px] mx-auto px-[20px] md:px-[30px] pb-[100px]">

        {{-- Header --}}
        <header class="flex flex-col gap-[14px] pt-[18px]">
            <x-top-banner />
            <x-navbar />
        </header>

        {{-- Page Title Banner --}}
        <div class="bg-[#ffdecc] border-2 border-[#262626] flex flex-col gap-[16px] items-center justify-center mt-[30px] py-[60px] md:py-[80px] px-[20px] relative rounded-[12px] text-center overflow-hidden">
            <div class="absolute top-[-40px] left-[-40px] size-[160px] bg-[#ff8d4d] opacity-20 rounded-full"></div>
            <div class="absolute bottom-[-60px] right-[-60px] size-[220px] bg-[#ff8d4d] opacity-20 rounded-full"></div>
            <div class="relative z-10 flex flex-col gap-[12px] items-center">
                <div class="bg-white border-2 border-[#262626] flex items-start px-[14px] py-[8px] rounded-[6px]">
                    <p class="font-['Outfit'] font-medium text-[#333] text-[14px] leading-[1.5]">Our Academics</p>
                </div>
                <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[40px] md:text-[58px] xl:text-[72px] leading-[1.2]">
                    Our Academic Programs
                </h1>
                <p class="font-['Outfit'] font-medium text-[#333] text-[16px] md:text-[20px] leading-[1.5] max-w-[700px]">
                    Explore our comprehensive curriculum designed to nurture every child's potential through play, exploration, and guided learning.
                </p>
            </div>
        </div>

        {{-- Main Content --}}
        <main>
            <x-academics.hero-section />
            <x-academics.special-features />
            <x-academics.what-students-learn />
            <x-academics.gallery-section />
        </main>

        {{-- Footer --}}
        <x-footer />

    </div>

</body>
</html>
