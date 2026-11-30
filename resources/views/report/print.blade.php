<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan {{ ucfirst($type) }} | Pabrik Tahu Tempe Mang Odoy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/print.css') }}">
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()" class="btn btn-dark">Cetak / Simpan PDF</button>
        <a href="{{ route('laporan.index', ['tab' => $type === 'ringkasan' ? 'penjualan' : $type, 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-light">Kembali ke Laporan</a>
    </div>

    <header class="header">
        <div>
            <h1>PABRIK TAHU TEMPE MANG ODOY</h1>
            <p>Laporan {{ ucfirst($type) }} Resmi</p>
        </div>
        <div class="meta">
            <div>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
            <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </header>

    <section class="kpi-grid">
        <div class="kpi">
            <div class="kpi-label">Total Penjualan</div>
            <div class="kpi-val">Rp {{ number_format($totalOmset, 0, ',', '.') }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Total Pengeluaran</div>
            <div class="kpi-val">Rp {{ number_format($totalBahanBaku, 0, ',', '.') }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Piutang Tertagih</div>
            <div class="kpi-val">Rp {{ number_format($totalPiutangTertagih, 0, ',', '.') }}</div>
        </div>
        <div class="kpi">
            <div class="kpi-label">Laba Bersih ({{ $netMargin }}%)</div>
            <div class="kpi-val">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div>
        </div>
    </section>

    @if($type === 'penjualan' || $type === 'ringkasan')
        <h2 style="font-size:15px; margin: 20px 0 8px;">Rincian Penjualan Produk</h2>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="num">Harga</th>
                    <th class="num">Terjual</th>
                    <th class="num">Total Omset</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productBreakdown as $row)
                    <tr>
                        <td>{{ $row['name'] }}</td>
                        <td class="num">Rp {{ number_format($row['price'], 0, ',', '.') }}</td>
                        <td class="num">{{ number_format($row['qty_sold'], 0, ',', '.') }} {{ $row['unit'] }}</td>
                        <td class="num"><strong>Rp {{ number_format($row['total_omset'], 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center; color:#6a6a6a;">Tidak ada penjualan produk pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if($type === 'pengeluaran' || $type === 'ringkasan')
        <h2 style="font-size:15px; margin: 20px 0 8px;">Rincian Pengeluaran</h2>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Uraian</th>
                    <th>Supplier</th>
                    <th class="num">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                    <tr>
                        <td>{{ $exp->expense_date->format('d/m/Y') }}</td>
                        <td>{{ $exp->category }}</td>
                        <td>{{ $exp->title }}</td>
                        <td>{{ $exp->supplier ?: '-' }}</td>
                        <td class="num"><strong>Rp {{ number_format($exp->amount, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; color:#6a6a6a;">Tidak ada pengeluaran pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if($type === 'piutang' || $type === 'ringkasan')
        <h2 style="font-size:15px; margin: 20px 0 8px;">Daftar Piutang Aktif (Sisa: Rp {{ number_format($totalSisaPiutang, 0, ',', '.') }})</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th class="num">Sisa Piutang</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customersWithDebt as $cust)
                    <tr>
                        <td>{{ $cust->name }}</td>
                        <td>{{ $cust->phone ?: '-' }}</td>
                        <td>{{ $cust->address ?: ($cust->market_name ?: '-') }}</td>
                        <td class="num"><strong>Rp {{ number_format($cust->current_debt, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center; color:#6a6a6a;">Tidak ada piutang aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
