<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | POS Akuntansi Mang Odoy</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-white">

    <main class="w-full max-w-md airbnb-card p-7 sm:p-9">
        <div class="flex items-center gap-3 mb-7">
            <img src="{{ asset('images/logo-mang-odoy.png') }}" alt="Logo Mang Odoy" width="44" height="44" class="w-11 h-11 object-contain shrink-0">
            <div>
                <h1 class="text-[22px] font-semibold text-[#222222] tracking-[-0.44px] leading-tight">Reset Password</h1>
                <p class="text-sm text-[#6a6a6a]">Verifikasi dengan kode pemulihan akun pemilik</p>
            </div>
        </div>

        @if($errors->any())
            <div role="alert" class="mb-5 p-3.5 rounded-[14px] bg-red-50 border border-[#c13515]/30 text-sm text-[#c13515]">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.reset.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="reset_username" class="block text-sm font-semibold text-[#222222] mb-1.5">Username</label>
                <input id="reset_username"
                       name="username"
                       type="text"
                       required
                       autocomplete="username"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username"
                       class="input-airbnb">
            </div>

            <div>
                <label for="recovery_code" class="block text-sm font-semibold text-[#222222] mb-1.5">Kode Pemulihan (PIN)</label>
                <div class="relative">
                    <input id="recovery_code"
                           name="recovery_code"
                           type="password"
                           inputmode="numeric"
                           required
                           placeholder="Masukkan kode pemulihan"
                           class="input-airbnb pr-12">
                    <button type="button"
                            data-password-toggle="recovery_code"
                            aria-label="Lihat kode pemulihan"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-[#6a6a6a] hover:text-[#222222]">
                        <svg data-eye-open class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                        <svg data-eye-closed class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="new_password" class="block text-sm font-semibold text-[#222222] mb-1.5">Password Baru</label>
                <div class="relative">
                    <input id="new_password"
                           name="password"
                           type="password"
                           required
                           minlength="4"
                           autocomplete="new-password"
                           placeholder="Minimal 4 karakter"
                           class="input-airbnb pr-12">
                    <button type="button"
                            data-password-toggle="new_password"
                            aria-label="Lihat password"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-[#6a6a6a] hover:text-[#222222]">
                        <svg data-eye-open class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                        <svg data-eye-closed class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="new_password_confirmation" class="block text-sm font-semibold text-[#222222] mb-1.5">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input id="new_password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           minlength="4"
                           autocomplete="new-password"
                           placeholder="Ulangi password baru"
                           class="input-airbnb pr-12">
                    <button type="button"
                            data-password-toggle="new_password_confirmation"
                            aria-label="Lihat password"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-1 my-auto w-11 h-11 rounded-lg flex items-center justify-center text-[#6a6a6a] hover:text-[#222222]">
                        <svg data-eye-open class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                        <svg data-eye-closed class="w-5 h-5 hidden" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.97 9.97 0 01-2.293 3.742M6.228 6.228A9.969 9.969 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.482 0 2.89-.322 4.156-.9"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="motion-press w-full min-h-[48px] px-6 py-3 rounded-lg bg-[#222222] hover:bg-[#e00b41] text-white text-base font-semibold transition-colors">
                Simpan Password Baru
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-[#6a6a6a] hover:text-[#222222]">
                Kembali ke halaman masuk
            </a>
        </div>
    </main>

    <script defer src="{{ asset('js/password-toggle.js') }}"></script>
</body>
</html>
