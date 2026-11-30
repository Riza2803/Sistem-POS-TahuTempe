@extends('layouts.app')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk Tahu & Tempe')
@section('page_subtitle', 'Kelola foto produk, harga jual, HPP, dan stok etalase harian.')

@section('top_actions')
    <button type="button"
            onclick="openProductModal()"
            class="btn-brand motion-press min-h-[44px] px-5 py-2.5 text-sm">
        Tambah Produk
    </button>
@endsection

@section('content')
    <section data-gsap-stagger class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-7">
        <article class="airbnb-card motion-lift p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Varian Produk</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">{{ $totalProducts }}</p>
        </article>
        <article class="airbnb-card motion-lift p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Stok Etalase</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">{{ number_format($totalStockUnits, 0, ',', '.') }}</p>
        </article>
        <article class="airbnb-card motion-lift p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Produk Stok Menipis (&le; 20)</p>
            <p class="text-[26px] font-bold {{ $lowStockCount > 0 ? 'text-error-red' : 'text-near-black' }} number-mono mt-2 heading-display">{{ $lowStockCount }}</p>
        </article>
    </section>

    <!-- Search & Category Filter -->
    <form method="GET" action="{{ route('produk.index') }}" class="flex flex-wrap items-center gap-3 mb-6">
        <div class="flex-1 min-w-[220px]">
            <label for="search-product" class="sr-only">Cari produk</label>
            <input id="search-product" name="q" type="text" value="{{ $search }}" placeholder="Cari nama atau kode produk..." class="input-airbnb">
        </div>
        <div class="min-w-[180px]">
            <label for="filter-category" class="sr-only">Kategori produk</label>
            <select id="filter-category" name="category_id" class="input-airbnb">
                <option value="all">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary-dark motion-press min-h-[44px] px-5 py-2.5 text-sm">Terapkan Filter</button>
    </form>

    <!-- Airbnb Photography-First Product Cards -->
    @if($products->isEmpty())
        <section class="airbnb-card p-10 text-center">
            <p class="text-base font-semibold text-near-black">Produk tidak ditemukan</p>
            <p class="text-sm text-secondary-gray mt-1">Ubah kata kunci pencarian atau tambahkan produk baru beserta fotonya.</p>
        </section>
    @else
        <section data-gsap-stagger class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($products as $product)
                <article class="airbnb-card motion-lift overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="parallax-stage aspect-[16/10] w-full bg-surface-light relative overflow-hidden">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}"
                                     alt="{{ $product->name }}"
                                     width="640"
                                     height="400"
                                     data-parallax="-14"
                                     class="parallax-layer w-full h-[112%] object-cover -mt-2 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-secondary-gray px-4 text-center">
                                    <svg class="w-9 h-9 mb-2 text-border-gray" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-xs font-semibold">Foto belum diunggah</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-[14px] text-xs font-semibold bg-white/95 text-near-black shadow-sm">
                                {{ $product->category->name ?? $product->tag_name ?? 'Produk' }}
                            </span>
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-[14px] text-[11px] font-semibold number-mono bg-near-black/85 text-white">
                                {{ $product->code }}
                            </span>
                        </div>

                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-semibold text-near-black heading-feature">{{ $product->name }}</h2>
                                <span class="text-xs font-semibold number-mono px-2.5 py-1 rounded-[14px] shrink-0 {{ $product->stock <= 20 ? 'bg-red-50 text-error-red' : 'bg-surface-light text-near-black' }}">
                                    Stok {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}
                                </span>
                            </div>

                            <div class="mt-3 flex items-baseline justify-between">
                                <p class="text-xl font-bold text-near-black number-mono">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-secondary-gray">/ {{ $product->unit }}</span>
                                </p>
                                <p class="text-xs text-secondary-gray number-mono">
                                    HPP Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 pb-5 pt-3 border-t border-border-soft flex items-center justify-between gap-3">
                        <button type="button"
                                onclick='openProductModal(@json($product))'
                                class="btn-outline-dark motion-press flex-1 min-h-[42px] px-4 py-2 text-xs">
                            Ubah &amp; Foto
                        </button>
                        <form action="{{ route('produk.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-[42px] px-4 py-2 rounded-lg text-xs font-semibold text-error-red hover:bg-red-50">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    <!-- Modal: Create / Edit Product with Photo Upload -->
    <div id="modal-product" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 id="product-modal-title" class="text-lg font-semibold text-near-black heading-feature">Tambah Produk Baru</h2>
                <button type="button" onclick="document.getElementById('modal-product').classList.add('hidden')" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="product-form" action="{{ route('produk.store') }}" data-store-url="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="product-method" value="POST">

                <!-- Photo Upload + Live Preview -->
                <div>
                    <label for="prod_image" class="block text-xs font-semibold text-near-black mb-1.5">Foto Produk (JPG, PNG, WEBP, maks. 2MB)</label>
                    <div id="prod-image-preview-wrap" class="aspect-[16/10] w-full rounded-[14px] bg-surface-light border border-border-soft overflow-hidden mb-2.5 flex items-center justify-center">
                        <img id="prod-image-preview" src="" alt="Pratinjau foto produk" class="hidden w-full h-full object-cover">
                        <span id="prod-image-placeholder" class="text-xs text-secondary-gray">Belum ada foto dipilih</span>
                    </div>
                    <input id="prod_image" name="image" type="file" accept="image/jpeg,image/png,image/webp" onchange="previewProductImage(this)" class="input-airbnb text-xs">
                    <label id="remove-image-wrap" class="hidden mt-2 inline-flex items-center gap-2 text-xs text-secondary-gray">
                        <input id="prod_remove_image" name="remove_image" type="checkbox" value="1">
                        <span>Hapus foto produk saat ini</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prod_code" class="block text-xs font-semibold text-near-black mb-1.5">Kode Produk</label>
                        <input id="prod_code" name="code" type="text" required placeholder="Contoh: TH-01" class="input-airbnb">
                    </div>
                    <div>
                        <label for="prod_category" class="block text-xs font-semibold text-near-black mb-1.5">Kategori</label>
                        <select id="prod_category" name="category_id" class="input-airbnb">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="prod_name" class="block text-xs font-semibold text-near-black mb-1.5">Nama Produk</label>
                    <input id="prod_name" name="name" type="text" required placeholder="Contoh: Tahu Goreng" class="input-airbnb">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prod_unit" class="block text-xs font-semibold text-near-black mb-1.5">Satuan</label>
                        <input id="prod_unit" name="unit" type="text" required value="bungkus" placeholder="bungkus / papan" class="input-airbnb">
                    </div>
                    <div>
                        <label for="prod_stock" class="block text-xs font-semibold text-near-black mb-1.5">Stok Saat Ini</label>
                        <input id="prod_stock" name="stock" type="number" min="0" required value="0" class="input-airbnb number-mono">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="prod_price" class="block text-xs font-semibold text-near-black mb-1.5">Harga Jual (Rp)</label>
                        <input id="prod_price" name="price" type="number" min="0" step="100" required class="input-airbnb number-mono">
                    </div>
                    <div>
                        <label for="prod_cost" class="block text-xs font-semibold text-near-black mb-1.5">HPP / Modal per Unit (Rp)</label>
                        <input id="prod_cost" name="cost_price" type="number" min="0" step="100" value="0" class="input-airbnb number-mono">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-product').classList.add('hidden')" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-primary-dark min-h-[44px] px-6 py-2 text-sm">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/products.js') }}"></script>
@endpush
