<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin – Baitul Qur'an Camba</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Raleway:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#fff5f0] min-h-screen flex items-center justify-center px-[20px] py-[40px]">

    <div class="w-full max-w-[480px] flex flex-col gap-[32px]">

        {{-- Logo / Brand --}}
        <div class="flex flex-col items-center gap-[12px] text-center">
            <div class="bg-[#ff8d4d] border-2 border-[#262626] rounded-[12px] w-[64px] h-[64px] flex items-center justify-center shadow-[4px_4px_0px_#262626]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[34px] h-[34px] text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="flex flex-col gap-[4px]">
                <h1 class="font-['Raleway'] font-bold text-[#1a1a1a] text-[24px] md:text-[28px] leading-[1.3]">Baitul Qur'an Camba</h1>
                <p class="font-['Outfit'] font-medium text-[#59595a] text-[14px] md:text-[15px] leading-[1.5]">Panel Admin – Masuk untuk melanjutkan</p>
            </div>
        </div>

        {{-- Login Card --}}
        <div
            x-data="{
                showPassword: false,
                loading: false,
                error: '',
                submit() {
                    this.loading = true;
                    this.error = '';
                    setTimeout(() => {
                        this.loading = false;
                        this.error = 'Email atau password salah. Silakan coba lagi.';
                    }, 1000);
                }
            }"
            class="bg-white border-2 border-[#262626] rounded-[12px] shadow-[6px_6px_0px_#262626] p-[32px] md:p-[40px]"
        >
            {{-- Error alert --}}
            @if(session('error'))
            <div class="bg-[#ffe5e5] border-2 border-[#e53e3e] rounded-[8px] px-[16px] py-[12px] mb-[24px] flex items-start gap-[10px]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px] text-[#e53e3e] shrink-0 mt-[1px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <p class="font-['Outfit'] font-medium text-[#c53030] text-[14px] leading-[1.5]">{{ session('error') }}</p>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="flex flex-col gap-[20px]">
                @csrf

                {{-- Email --}}
                <div class="flex flex-col gap-[8px]">
                    <label for="email" class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[16px] leading-[1.5]">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        required
                        autofocus
                        autocomplete="email"
                        value="{{ old('email') }}"
                        placeholder="admin@baitulquran.com"
                        class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[16px] p-[14px] md:p-[16px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors @error('email') border-red-500 @enderror"
                    >
                    @error('email')
                    <p class="font-['Outfit'] font-medium text-red-500 text-[13px] leading-[1.4]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-[8px]">
                    <label for="password" class="font-['Outfit'] font-semibold text-[#4c4c4c] text-[15px] md:text-[16px] leading-[1.5]">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="bg-[#fffcfa] border-2 border-[#262626] font-['Outfit'] font-medium text-[#262626] placeholder-[#59595a] text-[15px] md:text-[16px] p-[14px] md:p-[16px] pr-[50px] rounded-[8px] w-full focus:outline-none focus:border-[#ff8d4d] transition-colors @error('password') border-red-500 @enderror"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute right-[14px] top-1/2 -translate-y-1/2 text-[#59595a] hover:text-[#262626] transition-colors"
                            tabindex="-1"
                        >
                            <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                    <p class="font-['Outfit'] font-medium text-red-500 text-[13px] leading-[1.4]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember me --}}
                <div class="flex items-center gap-[10px]">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        class="w-[18px] h-[18px] accent-[#ff8d4d] cursor-pointer"
                    >
                    <label for="remember" class="font-['Outfit'] font-medium text-[#555] text-[14px] md:text-[15px] leading-[1.5] cursor-pointer">Ingat saya</label>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="bg-[#ff8d4d] border-2 border-[#262626] font-['Outfit'] font-semibold text-[#262626] text-[15px] md:text-[17px] px-[40px] py-[14px] md:py-[16px] rounded-[8px] shadow-[4px_4px_0px_#262626] w-full hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0px_#262626] transition-all flex items-center justify-center gap-[10px] mt-[4px]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Masuk ke Panel Admin
                </button>
            </form>
        </div>

        {{-- Back to site --}}
        <div class="text-center">
            <a href="/" class="font-['Outfit'] font-medium text-[#59595a] text-[14px] hover:text-[#ff8d4d] transition-colors inline-flex items-center gap-[6px]">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-[16px] h-[16px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke website
            </a>
        </div>

    </div>

</body>
</html>
