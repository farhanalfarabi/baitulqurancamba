<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akademik – Pondok Pesantren Tahfizh Baitul Qur'an Camba</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-primary-wash min-h-screen">

    <div class="max-w-[1820px] mx-auto px-[20px] md:px-[30px] pb-[100px]">

        {{-- Header --}}
        <header class="flex flex-col gap-[14px] pt-[18px]">
            <x-top-banner />
            <x-navbar />
        </header>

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
