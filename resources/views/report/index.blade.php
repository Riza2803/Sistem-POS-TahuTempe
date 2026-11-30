@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan Penjualan, Pengeluaran & Piutang')
@section('page_subtitle', 'Rekapitulasi keuangan berbasis data transaksi aktual sesuai periode yang dipilih.')

@section('top_actions')
    <a href="{{ route('laporan.print', ['type' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
       target="_blank"
       class="btn-primary-dark inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 text-sm">
        Cetak Laporan {{ ucfirst($tab) }}
    </a>
@endsection

@section('content')
    <!-- Date & Category Filter -->
    <form method="GET" action="{{ route('laporan.index') }}" class="airbnb-card p-5 mb-6 flex flex-wrap items-end gap-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div>
            <label for="rep_start" class="block text-xs font-semibold text-secondary-gray mb-1">Dari Tanggal</label>
            <input id="rep_start" name="start_date" type="date" value="{{ $startDate }}" class="input-airbnb">
        </div>
        <div>
            <label for="rep_end" class="block text-xs font-semibold text-secondary-gray mb-1">Sampai Tanggal</label>
            <input id="rep_end" name="end_date" type="date" value="{{ $endDate }}" class="input-airbnb">
        </div>
        @if($tab === 'penjualan')
            <div class="min-w-[180px]">
                <label for="rep_cat" class="block text-xs font-semibold text-secondary-gray mb-1">Kategori Produk</label>
                <select id="rep_cat" name="category_id" class="input-airbnb">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <button type="submit" class="btn-primary-dark min-h-[44px] px-5 py-2.5 text-sm">Tampilkan</button>
    </form>

    <!-- 4 Real KPI Summary -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
        <article class="airbnb-card p-5">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Penjualan</p>
            <p class="text-2xl font-bold text-near-black number-mono mt-2">Rp {{ number_format($totalOmset, 0, ',', '.') }}</p>
            <p class="text-xs text-secondary-gray mt-1">{{ $transactions->count() }} transaksi tercatat</p>
        </article>
        <article class="airbnb-card p-5">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Pengeluaran</p>
            <p class="text-2xl font-bold text-near-black number-mono mt-2">Rp {{ number_format($totalBahanBaku, 0, ',', '.') }}</p>
            <p class="text-xs text-secondary-gray mt-1">{{ $expenses->count() }} catatan pengeluaran</p>
        </article>
        <article class="airbnb-card p-5">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Piutang Tertagih</p>
            <p class="text-2xl font-bold text-near-black number-mono mt-2">Rp {{ number_format($totalPiutangTertagih, 0, ',', '.') }}</p>
            <p class="text-xs text-secondary-gray mt-1">Sisa piutang aktif: Rp {{ number_format($totalSisaPiutang, 0, ',', '.') }}</p>
        </article>
        <article class="airbnb-card p-5">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Laba Bersih Periode</p>
            <p class="text-2xl font-bold {{ $labaBersih < 0 ? 'text-error-red' : 'text-near-black' }} number-mono mt-2">
                Rp {{ number_format($labaBersih, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-1">Margin: {{ $netMargin }}%</p>
        </article>
    </section>

    <!-- 3 Report Tabs (Sesuai Use Case: Laporan Penjualan, Laporan Pengeluaran, Laporan Piutang) -->
    <div role="tablist" aria-label="Jenis laporan" class="flex flex-wrap gap-2 mb-5">
        @foreach([
            'penjualan' => 'Laporan Penjualan',
            'pengeluaran' => 'Laporan Pengeluaran',
            'piutang' => 'Laporan Piutang',
        ] as $key => $label)
            <a role="tab"
               aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
               href="{{ route('laporan.index', ['tab' => $key, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="inline-flex items-center min-h-[44px] px-5 py-2.5 rounded-full text-sm font-semibold transition-colors {{ $tab === $key ? 'bg-near-black text-white' : 'bg-surface-light text-near-black hover:bg-border-soft' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Tab 1: Laporan Penjualan -->
    @if($tab === 'penjualan')
        <section class="airbnb-card overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border-soft flex items-center justify-between">
                <h2 class="text-base font-semibold text-near-black heading-feature">Rekap penjualan per produk</h2>
                <span class="text-xs text-secondary-gray number-mono">Total terjual: {{ number_format($totalItemsSold, 0, ',', '.') }} unit</span>
            </div>
            @if($productBreakdown->isEmpty() || $totalItemsSold == 0)
                <div class="p-10 text-center">
                    <p class="text-base font-semibold text-near-black">Belum ada data penjualan produk pada periode ini</p>
                    <p class="text-sm text-secondary-gray mt-1">Perluas rentang tanggal atau lakukan transaksi penjualan di kasir.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                            <tr>
                                <th class="px-6 py-3.5">Produk</th>
                                <th class="px-6 py-3.5 text-right">Harga Satuan</th>
                                <th class="px-6 py-3.5 text-right">Volume Terjual</th>
                                <th class="px-6 py-3.5 text-right">Total Omset</th>
                                <th class="px-6 py-3.5 text-right">Laba Kotor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-soft">
                            @foreach($productBreakdown as $row)
                                <tr>
                                    <td class="px-6 py-3.5 font-medium text-near-black">{{ $row['name'] }}</td>
                                    <td class="px-6 py-3.5 text-right number-mono text-secondary-gray">Rp {{ number_format($row['price'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-3.5 text-right number-mono">{{ number_format($row['qty_sold'], 0, ',', '.') }} {{ $row['unit'] }}</td>
                                    <td class="px-6 py-3.5 text-right number-mono font-semibold text-near-black">Rp {{ number_format($row['total_omset'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-3.5 text-right number-mono font-semibold text-near-black">Rp {{ number_format($row['gross_profit'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif

    <!-- Tab 2: Laporan Pengeluaran -->
    @if($tab === 'pengeluaran')
        <section class="airbnb-card overflow-hidden">
            <div class="px-6 py-4 border-b border-border-soft flex items-center justify-between">
                <h2 class="text-base font-semibold text-near-black heading-feature">Rincian pengeluaran periode terpilih</h2>
                <span class="text-xs font-semibold text-near-black number-mono">Total: Rp {{ number_format($totalBahanBaku, 0, ',', '.') }}</span>
            </div>
            @if($expenses->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-base font-semibold text-near-black">Tidak ada pengeluaran tercatat pada periode ini</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                            <tr>
                                <th class="px-6 py-3.5">Tanggal</th>
                                <th class="px-6 py-3.5">Kategori</th>
                                <th class="px-6 py-3.5">Uraian</th>
                                <th class="px-6 py-3.5">Supplier</th>
                                <th class="px-6 py-3.5 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-soft">
                            @foreach($expenses as $exp)
                                <tr>
                                    <td class="px-6 py-3.5 number-mono text-secondary-gray">{{ $exp->expense_date->format('d/m/Y') }}</td>
                                    <td class="px-6 py-3.5">{{ $exp->category }}</td>
                                    <td class="px-6 py-3.5 font-medium text-near-black">{{ $exp->title }}</td>
                                    <td class="px-6 py-3.5 text-secondary-gray">{{ $exp->supplier ?: '-' }}</td>
                                    <td class="px-6 py-3.5 text-right number-mono font-semibold text-near-black">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif

    <!-- Tab 3: Laporan Piutang -->
    @if($tab === 'piutang')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <section class="airbnb-card overflow-hidden">
                <div class="px-6 py-4 border-b border-border-soft">
                    <h2 class="text-base font-semibold text-near-black heading-feature">Daftar piutang belum lunas</h2>
                </div>
                @if($customersWithDebt->isEmpty())
                    <div class="p-8 text-center text-sm text-secondary-gray">Semua piutang pelanggan sudah lunas.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                                <tr>
                                    <th class="px-6 py-3">Pelanggan</th>
                                    <th class="px-6 py-3 text-right">Sisa Piutang</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-soft">
                                @foreach($customersWithDebt as $cust)
                                    <tr>
                                        <td class="px-6 py-3">
                                            <p class="font-medium text-near-black">{{ $cust->name }}</p>
                                            <p class="text-xs text-secondary-gray">{{ $cust->phone ?: '-' }}</p>
                                        </td>
                                        <td class="px-6 py-3 text-right number-mono font-semibold text-error-red">
                                            Rp {{ number_format($cust->current_debt, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="airbnb-card overflow-hidden">
                <div class="px-6 py-4 border-b border-border-soft">
                    <h2 class="text-base font-semibold text-near-black heading-feature">Riwayat pelunasan periode ini</h2>
                </div>
                @if($debtPayments->isEmpty())
                    <div class="p-8 text-center text-sm text-secondary-gray">Belum ada pembayaran piutang pada periode ini.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                                <tr>
                                    <th class="px-6 py-3">Tanggal &amp; Kwitansi</th>
                                    <th class="px-6 py-3">Pelanggan</th>
                                    <th class="px-6 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-soft">
                                @foreach($debtPayments as $pay)
                                    <tr>
                                        <td class="px-6 py-3 number-mono text-xs text-secondary-gray">
                                            {{ $pay->payment_date->format('d/m/Y') }}<br>{{ $pay->receipt_no }}
                                        </td>
                                        <td class="px-6 py-3 font-medium text-near-black">{{ $pay->customer->name ?? '-' }}</td>
                                        <td class="px-6 py-3 text-right number-mono font-semibold text-near-black">
                                            Rp {{ number_format($pay->amount_paid, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    @endif
@endsection
