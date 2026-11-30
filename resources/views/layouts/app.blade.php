<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | POS Akuntansi Mang Odoy</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.css">
    <script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('js/tailwind-config.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="min-h-screen flex bg-white text-near-black antialiased">

    <!-- Entry Loading Screen (hanya saat pertama kali buka web atau setelah login) -->
    <div id="page-loader"
         data-just-logged-in="{{ session('just_logged_in') ? '1' : '0' }}"
         class="loading-overlay {{ session('just_logged_in') ? '' : 'is-hidden' }}"
         role="status"
         aria-live="polite"
         aria-hidden="{{ session('just_logged_in') ? 'false' : 'true' }}">
        <img src="{{ asset('images/logo-mang-odoy.png') }}" alt="Logo Mang Odoy" width="52" height="52" class="w-13 h-13 object-contain">
        <p class="text-sm font-semibold text-near-black">Memuat POS Akuntansi Mang Odoy...</p>
        <div class="loading-bar-track" aria-hidden="true">
            <div class="loading-bar-fill"></div>
        </div>
    </div>

    @php
        $navGroups = [
            [
                'label' => 'Ringkasan',
                'items' => [
                    ['route' => 'dashboard', 'pattern' => 'dashboard*', 'label' => 'Dashboard'],
                ],
            ],
            [
                'label' => 'Operasional',
                'items' => [
                    ['route' => 'kasir.index', 'pattern' => 'kasir*', 'label' => 'Kelola Penjualan'],
                    ['route' => 'piutang.index', 'pattern' => 'piutang*', 'label' => 'Kelola Piutang'],
                    ['route' => 'bahan-baku.index', 'pattern' => 'bahan-baku*', 'label' => 'Pesan Bahan Baku'],
                ],
            ],
            [
                'label' => 'Master & Keuangan',
                'items' => [
                    ['route' => 'produk.index', 'pattern' => 'produk*', 'label' => 'Kelola Produk'],
                    ['route' => 'pelanggan.index', 'pattern' => 'pelanggan*', 'label' => 'Kelola Pelanggan'],
                    ['route' => 'modal.index', 'pattern' => 'modal*', 'label' => 'Kelola Modal'],
                    ['route' => 'pengeluaran.index', 'pattern' => 'pengeluaran*', 'label' => 'Kelola Pengeluaran'],
                ],
            ],
            [
                'label' => 'Pelaporan',
                'items' => [
                    ['route' => 'laporan.index', 'pattern' => 'laporan*', 'label' => 'Laporan & Cetak'],
                ],
            ],
        ];
        $currentUser = auth()->user();
        $initials = $currentUser ? strtoupper(substr($currentUser->name, 0, 2)) : 'MO';
    @endphp

    <!-- Mobile Backdrop -->
    <div id="mobile-nav-backdrop"
         class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"
         aria-hidden="true"></div>

    <!-- SIDEBAR NAVIGATION -->
    <aside id="sidebar-drawer"
           aria-label="Navigasi utama"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-border-soft flex flex-col justify-between transform -translate-x-full transition-transform duration-150 lg:translate-x-0 lg:static lg:w-64 shrink-0">
        <div class="overflow-y-auto">
            <!-- Brand Header -->
            <div class="px-6 py-5 border-b border-border-soft flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-mang-odoy.png') }}" alt="Logo Mang Odoy" width="40" height="40" class="w-10 h-10 object-contain shrink-0">
                    <div>
                        <div class="text-[16px] font-bold text-near-black leading-tight tracking-tight">Mang Odoy</div>
                        <div class="text-xs text-secondary-gray font-medium">POS &amp; Akuntansi</div>
                    </div>
                </a>
                <button type="button"
                        id="close-mobile-nav"
                        aria-label="Tutup menu navigasi"
                        class="lg:hidden w-11 h-11 rounded-full bg-surface-light text-near-black flex items-center justify-center hover:shadow-airbnb-hover">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Grouped Navigation Links -->
            <nav class="p-4 space-y-4">
                @foreach($navGroups as $group)
                    <div class="{{ !$loop->first ? 'pt-3.5 border-t border-border-soft' : '' }}">
                        <p class="px-3 mb-2 text-[11px] font-extrabold uppercase tracking-wider text-near-black">
                            {{ $group['label'] }}
                        </p>
                        <ul class="space-y-1">
                            @foreach($group['items'] as $item)
                                @php $active = request()->routeIs($item['pattern']); @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                       @if($active) aria-current="page" @endif
                                       class="flex items-center justify-between min-h-[44px] px-3.5 py-2.5 rounded-lg text-sm transition-colors {{ $active ? 'bg-surface-light text-near-black font-bold' : 'text-secondary-gray font-medium hover:bg-surface-light/70 hover:text-near-black' }}">
                                        <span>{{ $item['label'] }}</span>
                                        @if($active)
                                            <span class="w-2 h-2 rounded-full bg-rausch shrink-0" aria-hidden="true"></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </div>

        <!-- Account Footer -->
        <div class="p-4 border-t border-border-soft bg-white">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-near-black text-white flex items-center justify-center font-semibold text-xs shrink-0">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold text-near-black truncate">{{ $currentUser->name ?? 'Mang Odoy' }}</div>
                        <div class="text-xs text-secondary-gray capitalize">{{ $currentUser->role ?? 'Pemilik' }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <a href="{{ route('account.password.form') }}"
                       aria-label="Ganti password"
                       title="Ganti Password"
                       class="w-10 h-10 rounded-full bg-surface-light text-near-black hover:bg-near-black hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                aria-label="Keluar dari sistem"
                                title="Keluar"
                                class="w-10 h-10 rounded-full bg-surface-light text-near-black hover:bg-rausch hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen bg-white">
        <!-- Sticky Top Header -->
        <header class="bg-white border-b border-border-soft px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        id="open-mobile-nav"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        aria-controls="sidebar-drawer"
                        class="lg:hidden w-11 h-11 rounded-full bg-surface-light text-near-black flex items-center justify-center hover:shadow-airbnb-hover shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-xl sm:text-[22px] font-semibold text-near-black heading-display truncate">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs sm:text-sm text-secondary-gray mt-0.5 truncate">@yield('page_subtitle', 'Pabrik Tahu Tempe Mang Odoy')</p>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <span class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-surface-light text-xs font-semibold text-near-black">
                    {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMM Y') }}
                </span>
                @yield('top_actions')
            </div>
        </header>

        <!-- Flash Notifications -->
        @if(session('success'))
            <div role="status" class="mx-4 sm:mx-6 lg:mx-8 mt-5 p-4 rounded-[14px] bg-surface-light border border-near-black/15 text-near-black text-sm flex items-center justify-between gap-4">
                <span class="font-medium">{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup pesan" class="w-8 h-8 rounded-full hover:bg-white flex items-center justify-center text-secondary-gray">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="mx-4 sm:mx-6 lg:mx-8 mt-5 p-4 rounded-[14px] bg-red-50 border border-error-red/30 text-error-red text-sm flex items-center justify-between gap-4">
                <span class="font-medium">{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup peringatan" class="w-8 h-8 rounded-full hover:bg-white flex items-center justify-center text-error-red">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mx-4 sm:mx-6 lg:mx-8 mt-5 p-4 rounded-[14px] bg-red-50 border border-error-red/30 text-error-red text-sm">
                <p class="font-semibold mb-1">Periksa kembali isian formulir:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Main Page Content -->
        <main class="px-4 sm:px-6 lg:px-8 py-6 flex-1 max-w-[1440px] w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <script defer src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
