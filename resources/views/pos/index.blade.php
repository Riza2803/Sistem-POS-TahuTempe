@extends('layouts.app')

@section('title', 'Kelola Penjualan')
@section('page_title', 'Kelola Penjualan & Kasir POS')
@section('page_subtitle', 'Pilih produk tahu dan tempe, tentukan pelanggan, dan terbitkan nota tunai atau piutang.')

@section('top_actions')
    <span class="px-3.5 py-2 rounded-full bg-surface-light text-xs font-semibold text-near-black number-mono">
        Draft: {{ $draftInvoiceNo }}
    </span>
@endsection

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        <!-- Product Catalog (Left 2 cols) -->
        <section class="xl:col-span-2 space-y-5">
            <!-- Category Pills + Search -->
            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <button type="button" data-cat="all" class="cat-pill min-h-[40px] px-4 py-2 rounded-full text-xs font-semibold bg-near-black text-white shrink-0">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                        <button type="button" data-cat="{{ $cat->id }}" class="cat-pill min-h-[40px] px-4 py-2 rounded-full text-xs font-semibold bg-surface-light text-near-black hover:bg-border-soft shrink-0">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
                <div class="sm:w-64">
                    <label for="pos-search" class="sr-only">Cari produk di kasir</label>
                    <input id="pos-search" type="text" placeholder="Cari produk..." class="input-airbnb">
                </div>
            </div>

            <!-- Product Grid (Airbnb photography-first cards + GSAP stagger) -->
            <div id="pos-product-grid" data-gsap-stagger class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                @foreach($products as $product)
                    <button type="button"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->name }}"
                            data-price="{{ (float)$product->price }}"
                            data-unit="{{ $product->unit }}"
                            data-stock="{{ $product->stock }}"
                            data-category="{{ $product->category_id }}"
                            onclick="addToCart(this)"
                            @if($product->stock <= 0) disabled @endif
                            class="product-card airbnb-card motion-lift motion-press overflow-hidden text-left flex flex-col justify-between disabled:opacity-50 group">
                        <div class="w-full">
                            <div class="aspect-[16/10] w-full bg-surface-light relative overflow-hidden">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}"
                                         alt="{{ $product->name }}"
                                         width="480"
                                         height="300"
                                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-secondary-gray">
                                        <svg class="w-7 h-7 mb-1 text-border-gray" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-[11px] font-medium">Foto belum diunggah</span>
                                    </div>
                                @endif
                                <span class="absolute top-2.5 left-2.5 text-[11px] font-semibold px-2.5 py-0.5 rounded-[14px] bg-white/95 text-near-black shadow-xs">
                                    {{ $product->category->name ?? $product->tag_name ?? 'Produk' }}
                                </span>
                                <span class="absolute top-2.5 right-2.5 text-[11px] font-semibold number-mono px-2.5 py-0.5 rounded-[14px] {{ $product->stock <= 15 ? 'bg-red-50 text-error-red' : 'bg-near-black/80 text-white' }}">
                                    Stok {{ $product->stock }}
                                </span>
                            </div>
                            <div class="p-4 pb-3">
                                <h3 class="text-[16px] font-semibold text-near-black leading-snug">{{ $product->name }}</h3>
                            </div>
                        </div>
                        <div class="px-4 pb-4 pt-2.5 border-t border-border-soft flex items-baseline justify-between w-full">
                            <span class="text-base font-bold text-near-black number-mono">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="text-xs text-secondary-gray">/ {{ $product->unit }}</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>

        <!-- Cart & Checkout Panel (Right col) -->
        <aside class="airbnb-card p-6 sticky top-24 space-y-5">
            <div class="flex items-center justify-between border-b border-border-soft pb-4">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Keranjang Belanja</h2>
                <button type="button" onclick="clearCart()" class="text-xs font-semibold text-secondary-gray hover:text-error-red">Kosongkan</button>
            </div>

            <div id="cart-items" class="space-y-3 max-h-72 overflow-y-auto">
                <p id="cart-empty" class="text-sm text-secondary-gray text-center py-6">
                    Belum ada produk dipilih. Klik produk di sebelah kiri untuk menambahkan ke keranjang.
                </p>
            </div>

            <div class="space-y-4 pt-4 border-t border-border-soft">
                <div>
                    <label for="pos-customer" class="block text-xs font-semibold text-near-black mb-1.5">Pelanggan / Warung</label>
                    <select id="pos-customer" class="input-airbnb">
                        <option value="">Pembeli Umum (Tunai)</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }} (Utang: Rp {{ number_format($cust->current_debt, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="pos-payment" class="block text-xs font-semibold text-near-black mb-1.5">Metode Bayar</label>
                        <select id="pos-payment" onchange="togglePaymentFields()" class="input-airbnb">
                            <option value="cash">Tunai (Lunas)</option>
                            <option value="piutang">Bon / Piutang</option>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </div>
                    <div>
                        <label for="pos-discount" class="block text-xs font-semibold text-near-black mb-1.5">Diskon (Rp)</label>
                        <input id="pos-discount" type="number" min="0" step="500" value="0" oninput="renderCart()" class="input-airbnb number-mono">
                    </div>
                </div>

                <div id="field-cash">
                    <label for="pos-cash" class="block text-xs font-semibold text-near-black mb-1.5">Uang Diterima (Rp)</label>
                    <input id="pos-cash" type="number" min="0" step="1000" value="0" oninput="renderCart()" class="input-airbnb number-mono">
                    <p id="pos-change" class="text-xs text-secondary-gray mt-1 number-mono">Kembalian: Rp 0</p>
                </div>

                <div id="field-due-date" class="hidden">
                    <label for="pos-due-date" class="block text-xs font-semibold text-near-black mb-1.5">Tanggal Jatuh Tempo Piutang</label>
                    <input id="pos-due-date" type="date" value="{{ now()->addDays(7)->format('Y-m-d') }}" class="input-airbnb">
                </div>

                <div>
                    <label for="pos-notes" class="block text-xs font-semibold text-near-black mb-1.5">Catatan Transaksi</label>
                    <input id="pos-notes" type="text" placeholder="Opsional" class="input-airbnb">
                </div>
            </div>

            <!-- Totals -->
            <div class="pt-4 border-t border-border-soft space-y-2 text-sm">
                <div class="flex justify-between text-secondary-gray">
                    <span>Subtotal</span>
                    <span id="summary-subtotal" class="number-mono">Rp 0</span>
                </div>
                <div class="flex justify-between text-base font-bold text-near-black pt-1">
                    <span>Total Tagihan</span>
                    <span id="summary-total" class="number-mono">Rp 0</span>
                </div>
            </div>

            <div id="pos-error" role="alert" class="hidden p-3 rounded-[14px] bg-red-50 text-xs font-medium text-error-red"></div>

            <button type="button" id="btn-checkout" data-checkout-url="{{ route('kasir.checkout') }}" onclick="submitCheckout()" class="btn-brand w-full min-h-[48px] px-6 py-3 text-sm">
                Simpan Transaksi
            </button>
        </aside>
    </div>

    <!-- Modal: Konfirmasi Cetak Nota -->
    <div id="modal-receipt-confirm" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-md p-6 sm:p-7">
            <h2 class="text-lg font-semibold text-near-black heading-feature">Transaksi berhasil disimpan</h2>
            <p id="confirm-receipt-summary" class="text-sm text-secondary-gray mt-2"></p>
            <p class="text-sm font-medium text-near-black mt-3">Apakah Anda ingin mencetak nota untuk transaksi ini?</p>
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-6">
                <button type="button" id="btn-skip-receipt" onclick="finishWithoutPrint()" class="btn-outline-dark motion-press min-h-[44px] px-5 py-2.5 text-sm">
                    Tidak, Selesai
                </button>
                <button type="button" id="btn-print-receipt" onclick="printSavedReceipt()" class="btn-brand motion-press min-h-[44px] px-5 py-2.5 text-sm">
                    Ya, Cetak Nota
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/pos.js') }}"></script>
@endpush
