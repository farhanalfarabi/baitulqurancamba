{{-- Navbar: responsive - desktop/laptop full menu, mobile hamburger --}}
@php
$navLinks = [
    ['label' => 'Beranda',        'route' => '/',             'bg' => ''],
    ['label' => 'Tentang Kami',   'route' => '/about',        'bg' => ''],
    ['label' => 'Akademik',       'route' => '/academics',    'bg' => ''],
    ['label' => 'Pendaftaran',    'route' => '/admissions',   'bg' => ''],
    ['label' => 'Aktivitas',      'route' => '/student-life', 'bg' => ''],
    ['label' => 'Galeri',         'route' => '/gallery',      'bg' => ''],
    ['label' => 'Kontak',         'route' => '/contact',      'bg' => ''],
];
$currentPath = request()->getPathInfo();
@endphp

<nav id="main-navbar" class="navbar-sticky bg-white border-2 border-[#262626] border-solid flex items-center justify-between overflow-hidden relative rounded-[12px] w-full">
    {{-- Logo --}}
    <a href="/" class="bg-primary border-r-2 border-[#262626] border-solid flex items-center gap-[10px] px-[24px] py-[20px] lg:px-[24px] lg:py-[20px] md:px-[20px] md:py-[16px] shrink-0">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Baitul Qur'an Camba" class="h-8 w-8 object-contain shrink-0">
        <span class="font-['Raleway'] font-bold text-white text-[24px] md:text-[20px] sm:text-[18px] leading-none tracking-tight whitespace-nowrap">
            Baitul Qur'an Camba
        </span>
    </a>

    {{-- Desktop & Laptop Navigation (hidden on mobile) --}}
    <div class="hidden md:flex items-stretch h-full">
        @foreach($navLinks as $item)
            @php
                $isActive = $currentPath === $item['route'];
                $activeBg = $isActive ? 'bg-primary-tint' : $item['bg'];
            @endphp
            <a href="{{ $item['route'] }}"
               class="{{ $activeBg }} border-l-2 border-[#262626] border-solid flex items-center px-[34px] lg:px-[30px] py-[20px] lg:py-[16px] font-['Outfit'] font-medium text-[#262626] text-[20px] lg:text-[16px] leading-[1.5] whitespace-nowrap hover:bg-primary-tint transition-colors">
                {{ $item['label'] }}
            </a>
        @endforeach
        <a href="/daftar"
           class="{{ $currentPath === '/daftar' ? 'bg-primary-dark' : 'bg-primary' }} border-l-2 border-[#262626] border-solid flex items-center self-stretch px-[34px] lg:px-[30px] font-['Outfit'] font-semibold text-white text-[20px] lg:text-[16px] leading-[1.5] whitespace-nowrap hover:bg-primary-dark transition-colors">
            Daftar
        </a>
    </div>

    {{-- Mobile Hamburger Button --}}
    <div class="md:hidden bg-primary-tint border-l-2 border-[#262626] border-solid flex items-center justify-center px-[20px] py-[16px]">
        <button id="mobile-menu-btn" aria-label="Toggle menu" class="flex flex-col gap-[5px]">
            <span class="block w-[28px] h-[2px] bg-[#262626] rounded transition-all"></span>
            <span class="block w-[28px] h-[2px] bg-[#262626] rounded transition-all"></span>
            <span class="block w-[28px] h-[2px] bg-[#262626] rounded transition-all"></span>
        </button>
    </div>
</nav>

{{-- Mobile Dropdown Menu --}}
<div id="mobile-menu" class="md:hidden hidden bg-white border-2 border-[#262626] border-solid border-t-0 rounded-b-[12px] overflow-hidden w-full">
    @foreach($navLinks as $item)
        @php
            $isActive = $currentPath === $item['route'];
            $activeBg = $isActive ? 'bg-primary-tint' : $item['bg'];
        @endphp
        <a href="{{ $item['route'] }}"
           class="{{ $activeBg }} border-b-2 border-[#262626] border-solid flex items-center px-[24px] py-[16px] font-['Outfit'] font-medium text-[#262626] text-[16px] leading-[1.5] hover:bg-primary-tint transition-colors">
            {{ $item['label'] }}
        </a>
    @endforeach
    <a href="/daftar"
       class="{{ $currentPath === '/daftar' ? 'bg-primary-dark' : 'bg-primary' }} border-b-2 border-[#262626] border-solid flex items-center px-[24px] py-[16px] font-['Outfit'] font-semibold text-white text-[16px] leading-[1.5] hover:bg-primary-dark transition-colors">
        Daftar Sekarang
    </a>
</div>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Navbar scroll effect
    const navbar = document.getElementById('main-navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });
</script>
