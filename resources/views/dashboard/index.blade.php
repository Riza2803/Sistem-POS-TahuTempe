@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Operasional & Keuangan')
@section('page_subtitle', 'Pantau arus kas, piutang warung, dan kesiapan stok bahan baku produksi.')

@section('top_actions')
    <a href="{{ route('kasir.index') }}" class="btn-brand inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm">
        Buka Kasir Penjualan
    </a>
@endsection

@section('content')
    <!-- Parallax Operational Overview Strip -->
    <section class="parallax-stage airbnb-card p-6 sm:p-8 mb-7 bg-white border border-border-soft" data-gsap-reveal>
        <div class="parallax-layer absolute -right-12 -top-12 w-56 h-56 rounded-full bg-surface-light/90 pointer-events-none" data-parallax="-32" aria-hidden="true"></div>
        <div class="parallax-layer absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-rausch/10 pointer-events-none" data-parallax="24" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="max-w-xl">
                <p class="text-xs font-bold uppercase tracking-wider text-rausch-dark">Ringkasan Harian Pabrik</p>
                <h2 class="text-2xl sm:text-[28px] font-bold text-near-black heading-display mt-1">
                    Omset bulan ini Rp {{ number_format($monthSales, 0, ',', '.') }}
                </h2>
                <p class="text-sm text-secondary-gray mt-1.5">
                    Pantau produksi tahu goreng, tempe plastik, dan tempe daun pisang bersama stok kedelai serta kayu bakar secara langsung.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('produk.index') }}" class="btn-outline-dark motion-press inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm">
                    Kelola Produk
                </a>
                <a href="{{ route('bahan-baku.index') }}" class="btn-primary-dark motion-press inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm">
                    Pesan Bahan Baku
                </a>
            </div>
        </div>
    </section>

    <!-- Alert Bar: Stok Bahan Baku Menipis (Sesuai Flowchart Cek Stok Kayu & Kedelai) -->
    @if($lowStockMaterials->isNotEmpty())
        <section aria-label="Peringatan stok bahan baku" class="mb-6 p-5 rounded-[20px] bg-red-50/70 border border-error-red/25 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-sm font-bold text-error-red">Stok bahan baku perlu segera dipesan</p>
                <p class="text-sm text-near-black mt-1">
                    @foreach($lowStockMaterials as $mat)
                        <span class="inline-block mr-3 font-medium">
                            {{ $mat->name }}: <strong class="number-mono">{{ rtrim(rtrim(number_format($mat->stock, 2, ',', '.'), '0'), ',') }} {{ $mat->unit }}</strong> (min. {{ rtrim(rtrim(number_format($mat->min_stock, 2, ',', '.'), '0'), ',') }})
                        </span>
                    @endforeach
                </p>
            </div>
            <a href="{{ route('bahan-baku.index') }}" class="btn-primary-dark inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm shrink-0">
                Pesan ke Supplier
            </a>
        </section>
    @endif

    <!-- Primary Decision Strip: 4 Real Financial Metrics + Modal -->
    <section aria-label="Ringkasan keuangan" data-gsap-stagger class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
        <article class="airbnb-card motion-lift p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Pemasukan Hari Ini</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">
                Rp {{ number_format($todayIncome, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-2">
                {{ $todayNotesCount }} nota tercatat hari ini (Omset Rp {{ number_format($todaySalesTotal, 0, ',', '.') }})
            </p>
        </article>

        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Pengeluaran Hari Ini</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">
                Rp {{ number_format($todayExpenses, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-2">
                Bulan ini: Rp {{ number_format($monthExpenses, 0, ',', '.') }}
            </p>
        </article>

        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Piutang Belum Lunas</p>
            <p class="text-[26px] font-bold text-error-red number-mono mt-2 heading-display">
                Rp {{ number_format($totalDebt, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-2">
                {{ $activeDebtorsCount }} pelanggan masih memiliki saldo bon
            </p>
        </article>

        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Modal Bersih</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">
                Rp {{ number_format($totalModal, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-2">
                Laba harian: Rp {{ number_format($netProfit, 0, ',', '.') }} ({{ $profitMargin }}%)
            </p>
        </article>
    </section>

    <!-- Main Asymmetric Grid: Cashflow + Urgent Receivables -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        <!-- 7-Day Real Cashflow -->
        <section class="xl:col-span-2 airbnb-card p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-near-black heading-feature">Perbandingan kas masuk dan pengeluaran 7 hari terakhir</h2>
                    <p class="text-xs text-secondary-gray mt-0.5">Berdasarkan transaksi dibayar dan catatan pengeluaran di database</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-secondary-gray">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-near-black" aria-hidden="true"></span> Kas Masuk
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rausch" aria-hidden="true"></span> Pengeluaran
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-56 pt-4 border-b border-border-soft pb-3">
                @foreach($chartDays as $day)
                    @php
                        $inPct = $maxChartValue > 0 ? round(($day['income'] / $maxChartValue) * 100) : 0;
                        $outPct = $maxChartValue > 0 ? round(($day['expense'] / $maxChartValue) * 100) : 0;
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full gap-2">
                        <div class="w-full flex items-end justify-center gap-1.5 h-44">
                            <div class="w-3 sm:w-5 rounded-t-md bg-near-black transition-all"
                                 style="height: {{ max($inPct, $day['income'] > 0 ? 6 : 2) }}%"
                                 title="Masuk {{ $day['date'] }}: Rp {{ number_format($day['income'], 0, ',', '.') }}"></div>
                            <div class="w-3 sm:w-5 rounded-t-md bg-rausch transition-all"
                                 style="height: {{ max($outPct, $day['expense'] > 0 ? 6 : 2) }}%"
                                 title="Keluar {{ $day['date'] }}: Rp {{ number_format($day['expense'], 0, ',', '.') }}"></div>
                        </div>
                        <span class="text-xs {{ $day['is_today'] ? 'font-bold text-near-black' : 'text-secondary-gray' }}">
                            {{ $day['day_name'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Urgent Receivables -->
        <section class="airbnb-card p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <h2 class="text-lg font-semibold text-near-black heading-feature">Piutang jatuh tempo terdekat</h2>
                    <a href="{{ route('piutang.index') }}" class="text-xs font-semibold text-rausch-dark hover:underline">Kelola</a>
                </div>

                @if($urgentDebts->isEmpty())
                    <div class="py-8 text-center">
                        <p class="text-sm font-semibold text-near-black">Tidak ada piutang aktif</p>
                        <p class="text-xs text-secondary-gray mt-1">Semua tagihan pelanggan saat ini lunas.</p>
                    </div>
                @else
                    <ul class="divide-y divide-border-soft">
                        @foreach($urgentDebts as $debtor)
                            @php
                                $status = $debtor->debt_status;
                                $badgeClass = match($status) {
                                    'jatuh_tempo' => 'bg-red-50 text-error-red',
                                    'besok_tempo' => 'bg-amber-50 text-amber-900',
                                    default => 'bg-surface-light text-secondary-gray',
                                };
                                $statusLabel = match($status) {
                                    'jatuh_tempo' => 'Jatuh Tempo',
                                    'besok_tempo' => 'Besok Tempo',
                                    default => 'Belum Jatuh',
                                };
                            @endphp
                            <li class="py-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-near-black truncate">{{ $debtor->name }}</p>
                                    <p class="text-xs text-secondary-gray truncate">{{ $debtor->market_name ?? $debtor->address ?? 'Pelanggan tetap' }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-sm font-bold text-near-black number-mono">Rp {{ number_format($debtor->current_debt, 0, ',', '.') }}</p>
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-[14px] text-[11px] font-semibold {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>

    <!-- Bottom Row: Top Products + Active Material Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="airbnb-card p-6">
            <div class="flex items-center justify-between gap-2 mb-5">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Penjualan produk tertinggi bulan ini</h2>
                <a href="{{ route('produk.index') }}" class="text-xs font-semibold text-rausch-dark hover:underline">Kelola Produk</a>
            </div>

            @if($topProducts->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm font-semibold text-near-black">Belum ada penjualan produk bulan ini</p>
                    <p class="text-xs text-secondary-gray mt-1">Catat transaksi di menu Kelola Penjualan untuk melihat peringkat produk.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-border-soft text-xs font-semibold text-secondary-gray">
                                <th class="pb-3">Produk</th>
                                <th class="pb-3 text-right">Terjual</th>
                                <th class="pb-3 text-right">Total Omset</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-soft">
                            @foreach($topProducts as $item)
                                <tr>
                                    <td class="py-3 font-medium text-near-black">{{ $item->product_name }}</td>
                                    <td class="py-3 text-right number-mono text-secondary-gray">{{ number_format($item->qty_sold, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right number-mono font-semibold text-near-black">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="airbnb-card p-6">
            <div class="flex items-center justify-between gap-2 mb-5">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Pesanan bahan baku berjalan</h2>
                <a href="{{ route('bahan-baku.index') }}" class="text-xs font-semibold text-rausch-dark hover:underline">Lihat Semua</a>
            </div>

            @if($activeOrders->isEmpty())
                <div class="py-8 text-center">
                    <p class="text-sm font-semibold text-near-black">Tidak ada pesanan bahan baku aktif</p>
                    <p class="text-xs text-secondary-gray mt-1">Buat pesanan ke supplier kayu atau kedelai saat stok produksi menipis.</p>
                </div>
            @else
                <ul class="divide-y divide-border-soft">
                    @foreach($activeOrders as $order)
                        <li class="py-3.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-near-black truncate">{{ $order->material_name }}</p>
                                <p class="text-xs text-secondary-gray truncate">
                                    {{ $order->order_no }} | {{ $order->supplier->name ?? 'Supplier' }}
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-semibold text-near-black number-mono">
                                    {{ rtrim(rtrim(number_format($order->quantity, 2, ',', '.'), '0'), ',') }} {{ $order->unit }}
                                </p>
                                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-[14px] text-[11px] font-semibold bg-surface-light text-near-black capitalize">
                                    {{ $order->status }}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
