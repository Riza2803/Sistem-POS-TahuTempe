@extends('layouts.app')

@section('title', 'Kelola Piutang')
@section('page_title', 'Kelola Piutang Pelanggan')
@section('page_subtitle', 'Pantau sisa tagihan warung langganan, jatuh tempo, dan catat pelunasan cicilan.')

@section('top_actions')
    <button type="button"
            onclick="document.getElementById('modal-add-debt').classList.remove('hidden')"
            class="btn-brand min-h-[44px] px-5 py-2.5 text-sm">
        Catat Piutang Baru
    </button>
@endsection

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Sisa Piutang</p>
            <p class="text-[26px] font-bold text-error-red number-mono mt-2 heading-display">
                Rp {{ number_format($totalDebt, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-1">{{ $totalActiveDebtors }} pelanggan belum lunas</p>
        </article>
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Jatuh Tempo Hari Ini</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">
                Rp {{ number_format($dueTodayAmount, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-1">{{ $dueTodayCount }} warung perlu ditagih hari ini</p>
        </article>
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Status Filter Aktif</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">{{ $customers->count() }}</p>
            <p class="text-xs text-secondary-gray mt-1">Data ditampilkan sesuai filter</p>
        </article>
    </section>

    <!-- Status Pills + Search -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
        <div class="flex flex-wrap gap-2">
            @foreach([
                'all' => 'Semua',
                'jatuh_tempo' => 'Jatuh Tempo',
                'besok_tempo' => 'Besok Tempo',
                'belum_jatuh' => 'Belum Jatuh',
                'lunas' => 'Lunas',
            ] as $key => $label)
                <a href="{{ route('piutang.index', ['status' => $key, 'q' => $search]) }}"
                   class="inline-flex items-center min-h-[40px] px-4 py-2 rounded-full text-xs font-semibold transition-colors {{ $currentFilter === $key ? 'bg-near-black text-white' : 'bg-surface-light text-near-black hover:bg-border-soft' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('piutang.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $currentFilter }}">
            <label for="search-debt" class="sr-only">Cari warung atau nomor telepon</label>
            <input id="search-debt" name="q" type="text" value="{{ $search }}" placeholder="Cari nama warung / pasar..." class="input-airbnb sm:w-64">
            <button type="submit" class="btn-primary-dark min-h-[44px] px-4 py-2 text-xs">Cari</button>
        </form>
    </div>

    <!-- Receivables Table -->
    <section class="airbnb-card overflow-hidden">
        @if($customers->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-near-black">Tidak ada data piutang pada filter ini</p>
                <p class="text-sm text-secondary-gray mt-1">Ubah filter status atau catat transaksi bon baru dari menu Kelola Penjualan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                        <tr>
                            <th class="px-6 py-4">Pelanggan / Warung</th>
                            <th class="px-6 py-4">Kontak</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Sisa Piutang</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach($customers as $customer)
                            @php
                                $status = $customer->debt_status;
                                $badgeClass = match($status) {
                                    'jatuh_tempo' => 'bg-red-50 text-error-red',
                                    'besok_tempo' => 'bg-amber-50 text-amber-900',
                                    'lunas' => 'bg-emerald-50 text-emerald-800',
                                    default => 'bg-surface-light text-secondary-gray',
                                };
                                $statusLabel = match($status) {
                                    'jatuh_tempo' => 'Jatuh Tempo',
                                    'besok_tempo' => 'Besok Tempo',
                                    'lunas' => 'Lunas',
                                    default => 'Belum Jatuh',
                                };
                            @endphp
                            <tr class="hover:bg-surface-light/40">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-near-black">{{ $customer->name }}</p>
                                    <p class="text-xs text-secondary-gray">{{ $customer->address ?: ($customer->market_name ?: '-') }}</p>
                                </td>
                                <td class="px-6 py-4 number-mono text-secondary-gray whitespace-nowrap">{{ $customer->phone ?: '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-[14px] text-xs font-semibold {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right number-mono font-bold whitespace-nowrap {{ $customer->current_debt > 0 ? 'text-error-red' : 'text-near-black' }}">
                                    Rp {{ number_format($customer->current_debt, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if($customer->current_debt > 0)
                                        <button type="button"
                                                onclick="openPayModal({{ $customer->id }}, '{{ addslashes($customer->name) }}', {{ (float)$customer->current_debt }})"
                                                class="btn-primary-dark min-h-[38px] px-4 py-1.5 text-xs">
                                            Catat Bayar
                                        </button>
                                    @else
                                        <span class="text-xs text-secondary-gray">Sudah lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- Modal: Add Manual Debt -->
    <div id="modal-add-debt" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Catat Piutang Manual</h2>
                <button type="button" onclick="document.getElementById('modal-add-debt').classList.add('hidden')" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('piutang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="debt_cust" class="block text-xs font-semibold text-near-black mb-1.5">Pelanggan</label>
                    <select id="debt_cust" name="customer_id" required class="input-airbnb">
                        @foreach($allCustomerList as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="debt_amount" class="block text-xs font-semibold text-near-black mb-1.5">Jumlah Piutang (Rp)</label>
                        <input id="debt_amount" name="amount" type="number" min="1000" step="1000" required class="input-airbnb number-mono">
                    </div>
                    <div>
                        <label for="debt_due" class="block text-xs font-semibold text-near-black mb-1.5">Jatuh Tempo</label>
                        <input id="debt_due" name="due_date" type="date" required value="{{ now()->addDays(7)->format('Y-m-d') }}" class="input-airbnb">
                    </div>
                </div>
                <div>
                    <label for="debt_notes" class="block text-xs font-semibold text-near-black mb-1.5">Keterangan</label>
                    <input id="debt_notes" name="notes" type="text" placeholder="Contoh: Bon pengiriman tahu pagi" class="input-airbnb">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-debt').classList.add('hidden')" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-primary-dark min-h-[44px] px-6 py-2 text-sm">Simpan Piutang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Pay Debt -->
    <div id="modal-pay-debt" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7">
            <div class="flex items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-lg font-semibold text-near-black heading-feature">Catat Pembayaran Piutang</h2>
                    <p id="pay-customer-label" class="text-xs text-secondary-gray mt-0.5"></p>
                </div>
                <button type="button" onclick="document.getElementById('modal-pay-debt').classList.add('hidden')" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('piutang.pay') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="pay_customer_id" name="customer_id">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="pay_amount" class="block text-xs font-semibold text-near-black mb-1.5">Nominal Bayar (Rp)</label>
                        <input id="pay_amount" name="amount_paid" type="number" min="1000" step="1000" required class="input-airbnb number-mono">
                    </div>
                    <div>
                        <label for="pay_date" class="block text-xs font-semibold text-near-black mb-1.5">Tanggal Bayar</label>
                        <input id="pay_date" name="payment_date" type="date" required value="{{ now()->format('Y-m-d') }}" class="input-airbnb">
                    </div>
                </div>
                <div>
                    <label for="pay_method" class="block text-xs font-semibold text-near-black mb-1.5">Metode Pembayaran</label>
                    <select id="pay_method" name="payment_method" required class="input-airbnb">
                        <option value="cash">Tunai</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div>
                    <label for="pay_notes" class="block text-xs font-semibold text-near-black mb-1.5">Catatan</label>
                    <input id="pay_notes" name="notes" type="text" placeholder="Contoh: Cicilan tahap 1 atau pelunasan" class="input-airbnb">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-pay-debt').classList.add('hidden')" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-brand min-h-[44px] px-6 py-2 text-sm">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/receivables.js') }}"></script>
@endpush
