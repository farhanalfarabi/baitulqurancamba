<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Little Learners Academy</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-primary-wash min-h-screen">

    {{-- Page wrapper --}}
    <div class="max-w-[1820px] mx-auto px-[30px] pb-[100px]">

        {{-- Header: Top Banner + Navbar --}}
        <header class="flex flex-col gap-[14px] pt-[18px]">
            <x-top-banner />
            <x-navbar />
        </header>

        {{-- Main Content --}}
        <main>
            {{-- Hero --}}
            <x-hero-section />

            {{-- Academics / Programs --}}
            <x-academics-section />

            {{-- Features / Why Choose Us --}}
            <x-features-section />

            {{-- Testimonials --}}
            <x-testimonials-section :testimoni="$testimoni" />

            {{-- FAQ --}}
            <x-faq-section />
        </main>

        {{-- Footer --}}
        <x-footer />

    </div>

</body>

</html>
