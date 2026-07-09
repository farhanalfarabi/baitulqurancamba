<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') – Admin BQC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#eef2ff] min-h-screen" x-data="{ sidebarOpen: false }">

    <div class="flex min-h-screen">

        {{-- Sidebar Overlay (mobile) --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 bg-black/50 z-20 lg:hidden" style="display:none"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:static inset-y-0 left-0 z-30 w-[260px] bg-[#1e1b4b] border-r-2 border-[#312e81] flex flex-col transition-transform duration-300 shrink-0">

            {{-- Logo --}}
            <a href="/admin/dashboard" class="flex items-center gap-[12px] px-[24px] py-[20px] border-b-2 border-[#312e81]">
                <div class="bg-[#ff8d4d] border-2 border-[#ff8d4d] rounded-[8px] w-[36px] h-[36px] flex items-center justify-center shrink-0 shadow-[2px_2px_0px_rgba(0,0,0,0.3)]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px] text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <p class="font-['Raleway'] font-bold text-white text-[15px] leading-tight">Baitul Qur'an</p>
                    <p class="font-['Outfit'] font-medium text-[#a5b4fc] text-[11px] leading-tight">Panel Admin</p>
                </div>
            </a>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto py-[16px]">
                @php
                    $currentPath = request()->getPathInfo();
                    $navItems = [
                        ['label' => 'Dashboard',     'route' => '/admin/dashboard',   'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />'],
                        ['label' => 'Pendaftaran',   'route' => '/admin/pendaftaran', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />'],
                        ['label' => 'Pesan Kontak',  'route' => '/admin/kontak',      'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />'],
                        ['label' => 'Data Santri',   'route' => '/admin/santri',      'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />'],
                        ['label' => 'Data Guru',     'route' => '/admin/guru',        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />'],
                        ['label' => 'Kelola Website','route' => '/admin/website',     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />'],
                    ];
                @endphp

                @foreach($navItems as $item)
                    @php $isActive = str_starts_with($currentPath, $item['route']); @endphp
                    <a href="{{ $item['route'] }}"
                       class="{{ $isActive ? 'bg-[#4f46e5] border-l-4 border-[#ff8d4d] text-white' : 'border-l-4 border-transparent text-[#a5b4fc] hover:bg-[#2e2a6e] hover:text-white' }} flex items-center gap-[12px] px-[20px] py-[12px] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            {!! $item['icon'] !!}
                        </svg>
                        <span class="font-['Outfit'] font-medium text-[14px]">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Bottom: user info + logout --}}
            <div class="border-t-2 border-[#312e81] px-[20px] py-[16px]">
                <div class="flex items-center gap-[10px] mb-[12px]">
                    <div class="bg-gradient-to-br from-[#ff8d4d] to-[#e05a1a] rounded-full w-[32px] h-[32px] flex items-center justify-center shrink-0 border-2 border-[#ff8d4d]">
                        <span class="font-['Raleway'] font-bold text-white text-[13px]">A</span>
                    </div>
                    <div>
                        <p class="font-['Outfit'] font-semibold text-white text-[13px] leading-tight">Admin BQC</p>
                        <p class="font-['Outfit'] font-medium text-[#a5b4fc] text-[11px] leading-tight">Administrator</p>
                    </div>
                </div>
                <a href="/admin/login"
                   class="flex items-center gap-[8px] text-[#a5b4fc] hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span class="font-['Outfit'] font-medium text-[13px]">Keluar</span>
                </a>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">

            {{-- Topbar --}}
            <header class="bg-white border-b-2 border-[#c7d2fe] flex items-center justify-between px-[24px] py-[14px] sticky top-0 z-10">
                <div class="flex items-center gap-[14px]">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-[#4f46e5]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-['Raleway'] font-bold text-[#1e1b4b] text-[18px] md:text-[22px] leading-tight">@yield('title', 'Dashboard')</h1>
                        <p class="font-['Outfit'] font-medium text-[#6366f1] text-[12px] leading-tight">@yield('breadcrumb', 'Panel Admin')</p>
                    </div>
                </div>
                <div class="flex items-center gap-[12px]">
                    <a href="/" target="_blank"
                       class="hidden sm:flex items-center gap-[6px] bg-[#eef2ff] border-2 border-[#c7d2fe] font-['Outfit'] font-medium text-[#4f46e5] text-[13px] px-[14px] py-[8px] rounded-[8px] hover:bg-[#e0e7ff] transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        Lihat Website
                    </a>
                    <div class="bg-gradient-to-br from-[#ff8d4d] to-[#e05a1a] border-2 border-[#262626] rounded-full w-[36px] h-[36px] flex items-center justify-center shadow-[2px_2px_0px_#262626]">
                        <span class="font-['Raleway'] font-bold text-white text-[14px]">A</span>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-[20px] md:p-[30px]">
                @yield('content')
            </main>

        </div>
    </div>

    <x-ui.dialog />

</body>
</html>
