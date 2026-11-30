@extends('layouts.app')

@section('title', 'Kelola Pelanggan')
@section('page_title', 'Kelola Pelanggan & Mitra Warung')
@section('page_subtitle', 'Data kontak warung langganan, batas kredit, dan status saldo piutang.')

@section('top_actions')
    <button type="button"
            onclick="openCustomerModal()"
            class="btn-brand min-h-[44px] px-5 py-2.5 text-sm">
        Tambah Pelanggan
    </button>
@endsection

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Pelanggan Terdaftar</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">{{ $totalCustomers }}</p>
        </article>
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Pelanggan Memiliki Piutang</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">{{ $activeDebtors }}</p>
        </article>
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Saldo Piutang</p>
            <p class="text-[26px] font-bold text-error-red number-mono mt-2 heading-display">
                Rp {{ number_format($totalDebt, 0, ',', '.') }}
            </p>
        </article>
    </section>

    <form method="GET" action="{{ route('pelanggan.index') }}" class="flex flex-wrap items-center gap-3 mb-5">
        <div class="flex-1 min-w-[240px]">
            <label for="search-customer" class="sr-only">Cari pelanggan</label>
            <input id="search-customer" name="q" type="text" value="{{ $search }}" placeholder="Cari nama warung, nomor telepon, atau alamat pasar..." class="input-airbnb">
        </div>
        <button type="submit" class="btn-primary-dark min-h-[44px] px-5 py-2.5 text-sm">Cari</button>
    </form>

    <section class="airbnb-card overflow-hidden">
        @if($customers->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-near-black">Belum ada data pelanggan ditemukan</p>
                <p class="text-sm text-secondary-gray mt-1">Tambahkan warung atau mitra pasar agar dapat mencatat penjualan dan piutang.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                        <tr>
                            <th class="px-6 py-4">Nama Pelanggan</th>
                            <th class="px-6 py-4">No. Telepon</th>
                            <th class="px-6 py-4">Alamat / Pasar</th>
                            <th class="px-6 py-4 text-right">Batas Kredit</th>
                            <th class="px-6 py-4 text-right">Sisa Piutang</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach($customers as $customer)
                            <tr class="hover:bg-surface-light/40">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-near-black">{{ $customer->name }}</p>
                                    <p class="text-xs text-secondary-gray">{{ $customer->transactions_count }} transaksi</p>
                                </td>
                                <td class="px-6 py-4 number-mono text-secondary-gray whitespace-nowrap">{{ $customer->phone ?: '-' }}</td>
                                <td class="px-6 py-4 text-secondary-gray">{{ $customer->address ?: ($customer->market_name ?: '-') }}</td>
                                <td class="px-6 py-4 text-right number-mono text-secondary-gray whitespace-nowrap">
                                    Rp {{ number_format($customer->credit_limit, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right number-mono font-semibold whitespace-nowrap {{ $customer->current_debt > 0 ? 'text-error-red' : 'text-near-black' }}">
                                    Rp {{ number_format($customer->current_debt, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    <button type="button"
                                            onclick='openCustomerModal(@json($customer))'
                                            class="min-h-[36px] px-3 py-1.5 rounded-lg text-xs font-semibold bg-surface-light text-near-black hover:bg-border-soft">
                                        Ubah
                                    </button>
                                    <form action="{{ route('pelanggan.destroy', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-[36px] px-3 py-1.5 rounded-lg text-xs font-semibold text-error-red hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- Modal: Create / Edit Customer -->
    <div id="modal-customer" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 id="customer-modal-title" class="text-lg font-semibold text-near-black heading-feature">Tambah Pelanggan Baru</h2>
                <button type="button" onclick="document.getElementById('modal-customer').classList.add('hidden')" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="customer-form" action="{{ route('pelanggan.store') }}" data-store-url="{{ route('pelanggan.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="customer-method" value="POST">
                <div>
                    <label for="cust_name" class="block text-xs font-semibold text-near-black mb-1.5">Nama Pelanggan / Warung</label>
                    <input id="cust_name" name="name" type="text" required placeholder="Contoh: Warung Sayur Bu Siti" class="input-airbnb">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cust_phone" class="block text-xs font-semibold text-near-black mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input id="cust_phone" name="phone" type="text" placeholder="08xx-xxxx-xxxx" class="input-airbnb">
                    </div>
                    <div>
                        <label for="cust_limit" class="block text-xs font-semibold text-near-black mb-1.5">Batas Kredit (Rp)</label>
                        <input id="cust_limit" name="credit_limit" type="number" min="0" step="50000" value="5000000" class="input-airbnb number-mono">
                    </div>
                </div>
                <div>
                    <label for="cust_address" class="block text-xs font-semibold text-near-black mb-1.5">Alamat / Lokasi Pasar</label>
                    <textarea id="cust_address" name="address" rows="2" placeholder="Nama pasar, nomor los, atau alamat lengkap" class="input-airbnb"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-customer').classList.add('hidden')" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-primary-dark min-h-[44px] px-6 py-2 text-sm">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/customers.js') }}"></script>
@endpush
