<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Life – Little Learners Academy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-primary-wash min-h-screen">

    <div class="max-w-[1820px] mx-auto px-[20px] md:px-[30px] pb-[100px]">

        <header class="flex flex-col gap-[14px] pt-[18px]">
            <x-top-banner />
            <x-navbar />
        </header>

        <main>
            <x-student-life.hero-section />
            <x-student-life.activities-section />
            <x-student-life.events-section />
            <x-student-life.support-section />
        </main>

        <x-footer />

    </div>

</body>
</html>
