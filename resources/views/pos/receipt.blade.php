<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Penjualan {{ $transaction->invoice_no }} | Tahu Tempe Mang Odoy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/receipt.css') }}">
</head>
<body class="p-6 flex flex-col items-center">

    <div class="no-print mb-4 flex gap-3">
        <a href="{{ route('kasir.index') }}" class="px-4 py-2 bg-[#f2f2f2] hover:bg-[#e5e5e5] text-[#222222] text-xs font-bold rounded-lg">
            Kembali ke Kasir
        </a>
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-[#222222] hover:bg-[#e00b41] text-white text-xs font-bold rounded-lg">
            Cetak Nota
        </button>
    </div>

    <!-- Thermal Receipt Card -->
    <div class="w-80 bg-white p-6 rounded-lg shadow-md border border-gray-200 text-xs text-gray-800">
        
        <div class="text-center pb-3 border-b border-dashed border-gray-400 mb-3">
            <div class="font-extrabold text-sm tracking-wider">TAHU TEMPE MANG ODOY</div>
            <div class="text-[10px] text-gray-500">Pabrik Tahu  &amp; Tempe</div>
            <div class="text-[10px] text-gray-500">Perum Kopti • Telp/WA: 0851-1777-9087</div>
        </div>

        <div class="space-y-1 mb-3 text-[11px]">
            <div class="flex justify-between">
                <span>No. Nota:</span>
                <span class="font-bold">{{ $transaction->invoice_no }}</span>
            </div>
            <div class="flex justify-between">
                <span>Pelanggan:</span>
                <span>{{ $transaction->customer_name }}</span>
            </div>
            <div class="flex justify-between">
                <span>Waktu:</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kasir:</span>
                <span>{{ $transaction->user->name ?? 'Mang Odoy' }}</span>
            </div>
        </div>

        <div class="py-2 border-t border-b border-dashed border-gray-400 space-y-2 mb-3">
            @foreach($transaction->items as $it)
                <div class="flex justify-between items-start">
                    <div>
                        <div class="font-semibold">{{ $it->product_name }}</div>
                        <div class="text-[10px] text-gray-500">{{ $it->quantity }} x Rp {{ number_format($it->unit_price, 0, ',', '.') }}</div>
                    </div>
                    <div class="font-bold">
                        Rp {{ number_format($it->subtotal, 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div

        <div class="space-y-1 mb-3 text-[11px]">
            <div class="flex justify-between">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($transaction->discount > 0)
                <div class="flex justify-between text-red-600">
                    <span>Potongan Mitra:</span>
                    <span>- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="flex justify-between text-sm font-bold pt-1 border-t border-gray-400">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="pt-2 border-t border-dashed border-gray-400 text-[11px] space-y-1">
            <div class="flex justify-between">
                <span>Pembayaran:</span>
                <span class="font-bold uppercase {{ $transaction->payment_type === 'piutang' ? 'text-red-600' : 'text-green-700' }}">
                    {{ $transaction->payment_type === 'piutang' ? 'BON / PIUTANG' : 'TUNAI / CASH' }}
                </span>
            </div>

            @if($transaction->payment_type === 'piutang')
                <div class="flex justify-between font-bold text-amber-800">
                    <span>Jatuh Tempo:</span>
                    <span>{{ $transaction->due_date ? $transaction->due_date->format('d M Y') : '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Sisa Tagihan:</span>
                    <span class="font-bold text-red-600">Rp {{ number_format($transaction->balance_due, 0, ',', '.') }}</span>
                </div>
            @else
                <div class="flex justify-between">
                    <span>Diterima:</span>
                    <span>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>

        <div class="text-center pt-4 mt-3 border-t border-dashed border-gray-400 text-[10px] text-gray-500">
            Terima kasih atas kepercayaannya!<br>
            Tahu &amp; Tempe Segar Pilihan Setiap Hari.
        </div>

    </div>

</body>
</html>
