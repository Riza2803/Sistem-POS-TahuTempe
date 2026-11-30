<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | POS Akuntansi Mang Odoy</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-white">

    <!-- Loading Screen Saat Proses Masuk -->
    <div id="auth-loading-screen" class="loading-overlay is-hidden" role="status" aria-live="polite" aria-hidden="true">
        <img src="{{ asset('images/logo-mang-odoy.png') }}" alt="Logo Mang Odoy" width="56" height="56" class="w-14 h-14 object-contain">
        <div class="text-center">
            <p class="text-base font-semibold text-[#222222]">Memverifikasi akun...</p>
            <p class="text-xs text-[#6a6a6a] mt-1">Menyiapkan dashboard POS Akuntansi Mang Odoy</p>
        </div>
        <div class="loading-bar-track" aria-hidden="true">
            <div class="loading-bar-fill"></div>
        </div>
    </div>

    <main data-login-card class="w-full max-w-md airbnb-card p-7 sm:p-9">
        <div class="flex items-center gap-3 mb-7">
            <img src="{{ asset('images/logo-mang-odoy.png') }}" alt="Logo Mang Odoy" width="44" height="44" class="w-11 h-11 object-contain shrink-0">
            <div>
                <h1 class="text-[22px] font-semibold text-[#222222] tracking-[-0.44px] leading-tight">Masuk ke POS Mang Odoy</h1>
                <p class="text-sm text-[#6a6a6a]">Sistem kasir, piutang, dan bahan baku pabrik</p>
            </div>
        </div>

        @if(session('info'))
            <div role="status" class="mb-5 p-3.5 rounded-[14px] bg-[#f2f2f2] text-sm text-[#222222]">
                {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-5 p-3.5 rounded-[14px] bg-red-50 border border-[#c13515]/30 text-sm text-[#c13515]">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="login-form" data-login-stagger action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="username" class="block text-sm font-semibold text-[#222222] mb-1.5">
                    Username
                </label>
                <input id="username"
                       name="username"
                       type="text"
                       required
                       autocomplete="username"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username"
                       class="input-airbnb">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-semibold text-[#222222]">
                        Password
                    </label>
                    <a href="{{ route('password.reset.form') }}" class="text-xs font-semibold text-[#6a6a6a] hover:text-[#e00b41]">
                        Lupa password?
                    </a>
                </div>
                <div class="relative">
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan password"
                           class="input-airbnb pr-12">
                    <button type="button"
                            id="toggle-password"
                            aria-label="Lihat password"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-[#6a6a6a] hover:text-[#222222] transition-colors">
                        <svg id="icon-eye-open" class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                        <svg id="icon-eye-closed" class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button id="login-submit"
                    type="submit"
                    class="motion-press w-full min-h-[48px] px-6 py-3 rounded-lg bg-[#222222] hover:bg-[#e00b41] text-white text-base font-semibold transition-colors">
                Masuk Sistem
            </button>
        </form>
    </main>

    <script defer src="{{ asset('js/auth-login.js') }}"></script>
</body>
</html>
