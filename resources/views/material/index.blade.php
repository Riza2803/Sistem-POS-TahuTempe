@extends('layouts.app')

@section('title', 'Pesan Bahan Baku')
@section('page_title', 'Pesan Bahan Baku & Kontrol Stok Produksi')
@section('page_subtitle', 'Pantau stok kedelai dan kayu bakar, buat pesanan ke supplier, dan konfirmasi penerimaan barang.')

@section('top_actions')
    <button type="button"
            onclick="openManageSupplierModal()"
            class="btn-outline-dark min-h-[44px] px-4 py-2 text-sm">
        Kelola Supplier
    </button>
    <button type="button"
            onclick="openOrderModal()"
            class="btn-brand min-h-[44px] px-5 py-2 text-sm">
        Buat Pesanan Bahan Baku
    </button>
@endsection

@section('content')
    <!-- Raw Material Stock Grid (Directly maps to Flowchart: Cek Stok Kayu & Cek Stok Kacang Kedelai) -->
    <section class="mb-8">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="text-lg font-semibold text-near-black heading-feature">Stok bahan baku gudang</h2>
            <span class="text-xs font-semibold text-secondary-gray">{{ $lowStockMaterials->count() }} bahan di bawah batas minimum</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($materials as $mat)
                <article class="airbnb-card p-5 flex flex-col justify-between gap-4 {{ $mat->is_low_stock ? 'ring-1 ring-error-red/40' : '' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold text-secondary-gray">{{ $mat->category }}</p>
                            <h3 class="text-base font-semibold text-near-black mt-0.5">{{ $mat->name }}</h3>
                            <p class="text-xs text-secondary-gray mt-1">
                                Pemasok utama: {{ $mat->defaultSupplier->name ?? 'Belum ditentukan' }}
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-[14px] text-[11px] font-semibold shrink-0 {{ $mat->is_low_stock ? 'bg-red-50 text-error-red' : 'bg-surface-light text-near-black' }}">
                            {{ $mat->is_low_stock ? 'Stok Menipis' : 'Stok Aman' }}
                        </span>
                    </div>

                    <div class="flex items-end justify-between gap-3 pt-3 border-t border-border-soft">
                        <div>
                            <p class="text-xs text-secondary-gray">Sisa Stok / Batas Min.</p>
                            <p class="text-xl font-bold number-mono {{ $mat->is_low_stock ? 'text-error-red' : 'text-near-black' }}">
                                {{ rtrim(rtrim(number_format($mat->stock, 2, ',', '.'), '0'), ',') }}
                                <span class="text-xs font-normal text-secondary-gray">/ {{ rtrim(rtrim(number_format($mat->min_stock, 2, ',', '.'), '0'), ',') }} {{ $mat->unit }}</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    onclick='openOrderModal(@json($mat))'
                                    class="btn-primary-dark min-h-[38px] px-3.5 py-1.5 text-xs">
                                Pesan
                            </button>
                        </div>
                    </div>

                    <!-- Quick Stock Adjustment -->
                    <form action="{{ route('bahan-baku.materials.update', $mat->id) }}" method="POST" class="flex items-center gap-2 pt-2 border-t border-border-soft/70">
                        @csrf
                        @method('PATCH')
                        <label for="stock-{{ $mat->id }}" class="sr-only">Update stok {{ $mat->name }}</label>
                        <input id="stock-{{ $mat->id }}" name="stock" type="number" step="0.5" min="0" value="{{ (float)$mat->stock }}" class="input-airbnb py-1.5 text-xs number-mono" title="Stok saat ini">
                        <input name="min_stock" type="hidden" value="{{ (float)$mat->min_stock }}">
                        <button type="submit" class="min-h-[36px] px-3 py-1.5 rounded-lg bg-surface-light hover:bg-border-soft text-xs font-semibold text-near-black shrink-0">
                            Update
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Purchase Orders Table (M.PesananBahanBaku) -->
    <section class="mb-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <h2 class="text-lg font-semibold text-near-black heading-feature">Riwayat pesanan bahan baku ({{ $activeOrderCount }} aktif)</h2>
            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'Semua', 'dipesan' => 'Dipesan', 'dikirim' => 'Dikirim', 'diterima' => 'Diterima'] as $key => $label)
                    <a href="{{ route('bahan-baku.index', ['status' => $key]) }}"
                       class="inline-flex items-center min-h-[38px] px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $statusFilter === $key ? 'bg-near-black text-white' : 'bg-surface-light text-near-black hover:bg-border-soft' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="airbnb-card overflow-hidden">
            @if($orders->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-base font-semibold text-near-black">Belum ada pesanan bahan baku</p>
                    <p class="text-sm text-secondary-gray mt-1">Buat pesanan ke supplier kedelai atau kayu bakar dari tombol di atas.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                            <tr>
                                <th class="px-6 py-4">No. Pesanan</th>
                                <th class="px-6 py-4">Supplier</th>
                                <th class="px-6 py-4">Bahan Baku</th>
                                <th class="px-6 py-4 text-right">Estimasi Biaya</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-soft">
                            @foreach($orders as $order)
                                <tr class="hover:bg-surface-light/40">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <p class="font-semibold text-near-black number-mono">{{ $order->order_no }}</p>
                                        <p class="text-xs text-secondary-gray number-mono">{{ $order->order_date->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-near-black">{{ $order->supplier->name ?? '-' }}</p>
                                        <p class="text-xs text-secondary-gray">{{ $order->supplier->phone ?? '' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-near-black">{{ $order->material_name }}</p>
                                        <p class="text-xs text-secondary-gray number-mono">
                                            {{ rtrim(rtrim(number_format($order->quantity, 2, ',', '.'), '0'), ',') }} {{ $order->unit }}
                                        </p>
                                    </td>
                                    <td class="px-6 py-4 text-right number-mono font-semibold text-near-black whitespace-nowrap">
                                        Rp {{ number_format($order->estimated_cost, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $stClass = match($order->status) {
                                                'diterima' => 'bg-emerald-50 text-emerald-800',
                                                'dikirim' => 'bg-amber-50 text-amber-900',
                                                'dibatalkan' => 'bg-red-50 text-error-red',
                                                default => 'bg-surface-light text-near-black',
                                            };
                                        @endphp
                                        <span class="inline-block px-3 py-1 rounded-[14px] text-xs font-semibold capitalize {{ $stClass }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        @if(in_array($order->status, ['dipesan', 'dikirim'], true))
                                            <form action="{{ route('bahan-baku.orders.status', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="diterima">
                                                <input type="hidden" name="record_expense" value="1">
                                                <button type="submit" class="btn-primary-dark min-h-[36px] px-3.5 py-1.5 text-xs">
                                                    Terima &amp; Tambah Stok
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-secondary-gray">
                                                {{ $order->received_at ? 'Diterima ' . $order->received_at->format('d/m') : 'Selesai' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <!-- Supplier Directory -->
    <section>
        <h2 class="text-lg font-semibold text-near-black heading-feature mb-4">Daftar supplier terdaftar</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($suppliers as $supplier)
                <article class="p-5 rounded-[14px] border border-border-soft bg-white">
                    <p class="text-xs font-semibold text-rausch-dark">{{ $supplier->material_type ?: 'Pemasok Bahan Baku' }}</p>
                    <h3 class="text-base font-semibold text-near-black mt-1">{{ $supplier->name }}</h3>
                    <p class="text-xs text-secondary-gray mt-1 number-mono">{{ $supplier->phone ?: 'No. telepon belum diisi' }}</p>
                    <p class="text-xs text-secondary-gray mt-1">{{ $supplier->address ?: 'Alamat belum diisi' }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Modal: Create Raw Material Order -->
    <div id="modal-add-order" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7 max-h-[90vh] overflow-y-auto overscroll-contain">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Buat Pesanan Bahan Baku</h2>
                <button type="button" onclick="closeAllModals()" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('bahan-baku.orders.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ord_date" class="block text-xs font-semibold text-near-black mb-1.5">Tanggal Pesan</label>
                        <input id="ord_date" name="order_date" type="date" required value="{{ now()->format('Y-m-d') }}" class="input-airbnb">
                    </div>
                    <div>
                        <label for="ord_supplier" class="block text-xs font-semibold text-near-black mb-1.5">Supplier</label>
                        <select id="ord_supplier" name="supplier_id" required class="input-airbnb">
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->material_type }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="ord_material" class="block text-xs font-semibold text-near-black mb-1.5">Pilih Bahan Baku Gudang</label>
                    <select id="ord_material" name="raw_material_id" class="input-airbnb" onchange="syncMaterialFields(this)">
                        <option value="">-- Input Manual --</option>
                        @foreach($materials as $mat)
                            <option value="{{ $mat->id }}"
                                    data-name="{{ $mat->name }}"
                                    data-unit="{{ $mat->unit }}"
                                    data-price="{{ (float)$mat->unit_price }}"
                                    data-supplier="{{ $mat->default_supplier_id }}">
                                {{ $mat->name }} (Sisa: {{ (float)$mat->stock }} {{ $mat->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label for="ord_material_name" class="block text-xs font-semibold text-near-black mb-1.5">Nama Bahan Baku</label>
                        <input id="ord_material_name" name="material_name" type="text" required placeholder="Contoh: Kacang Kedelai Impor" class="input-airbnb">
                    </div>
                    <div>
                        <label for="ord_unit" class="block text-xs font-semibold text-near-black mb-1.5">Satuan</label>
                        <input id="ord_unit" name="unit" type="text" required value="karung" class="input-airbnb">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ord_qty" class="block text-xs font-semibold text-near-black mb-1.5">Jumlah Pesan</label>
                        <input id="ord_qty" name="quantity" type="number" step="0.5" min="0.5" required value="5" class="input-airbnb number-mono">
                    </div>
                    <div>
                        <label for="ord_cost" class="block text-xs font-semibold text-near-black mb-1.5">Estimasi Total Biaya (Rp)</label>
                        <input id="ord_cost" name="estimated_cost" type="number" min="0" step="1000" required value="0" class="input-airbnb number-mono">
                    </div>
                </div>
                <div>
                    <label for="ord_notes" class="block text-xs font-semibold text-near-black mb-1.5">Catatan Pengiriman</label>
                    <textarea id="ord_notes" name="notes" rows="2" class="input-airbnb"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeAllModals()" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-primary-dark min-h-[44px] px-6 py-2 text-sm">Kirim Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Kelola Supplier (List, Tambah & Edit) -->
    <div id="modal-manage-supplier" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-2xl max-h-[90vh] flex flex-col p-6 sm:p-7 overflow-hidden">
            <div class="flex items-center justify-between gap-4 mb-4 pb-3 border-b border-border-soft shrink-0">
                <div>
                    <h2 class="text-lg font-semibold text-near-black heading-feature">Kelola Supplier Bahan Baku</h2>
                    <p class="text-xs text-secondary-gray mt-0.5">Daftar kontak supplier pemasok kedelai dan kayu bakar.</p>
                </div>
                <button type="button" onclick="closeAllModals()" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black shrink-0 hover:bg-border-soft">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Scrollable Body with overscroll-contain -->
            <div class="overflow-y-auto overscroll-contain pr-1 space-y-6">
                <!-- Form Tambah/Edit Supplier -->
                <div class="bg-surface-light/60 p-4 rounded-xl border border-border-soft">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h3 id="supplier-form-title" class="text-sm font-bold text-near-black">Tambah Supplier Baru</h3>
                        <button type="button" id="btn-cancel-edit-supplier" onclick="resetSupplierForm()" class="hidden text-xs text-rausch hover:underline font-semibold">
                            Batal Edit
                        </button>
                    </div>

                    <form id="supplier-form" action="{{ route('bahan-baku.suppliers.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <div id="supplier-method-field"></div>
                        <input type="hidden" id="supplier_id" name="id" value="">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="sup_name" class="block text-xs font-semibold text-near-black mb-1">Nama Supplier</label>
                                <input id="sup_name" name="name" type="text" required placeholder="Contoh: PT Kedelai Prima" class="input-airbnb text-xs py-2">
                            </div>
                            <div>
                                <label for="sup_type" class="block text-xs font-semibold text-near-black mb-1">Jenis Bahan Baku</label>
                                <input id="sup_type" name="material_type" type="text" placeholder="Kacang Kedelai / Kayu Bakar" class="input-airbnb text-xs py-2">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="sup_phone" class="block text-xs font-semibold text-near-black mb-1">Nomor Telepon / WA</label>
                                <input id="sup_phone" name="phone" type="text" placeholder="08xx-xxxx-xxxx" class="input-airbnb text-xs py-2">
                            </div>
                            <div>
                                <label for="sup_address" class="block text-xs font-semibold text-near-black mb-1">Alamat</label>
                                <input id="sup_address" name="address" type="text" placeholder="Alamat atau lokasi supplier" class="input-airbnb text-xs py-2">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-1">
                            <button type="submit" id="btn-submit-supplier" class="btn-primary-dark min-h-[38px] px-5 py-2 text-xs">
                                Simpan Supplier
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tabel Daftar Supplier -->
                <div>
                    <h3 class="text-sm font-bold text-near-black mb-3">Daftar Supplier Terdaftar ({{ $suppliers->count() }})</h3>
                    @if($suppliers->isEmpty())
                        <div class="p-6 text-center border border-dashed border-border-soft rounded-xl text-secondary-gray text-xs">
                            Belum ada supplier yang ditambahkan. Silakan tambahkan lewat form di atas.
                        </div>
                    @else
                        <div class="border border-border-soft rounded-xl overflow-hidden">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-surface-light border-b border-border-soft text-secondary-gray font-semibold">
                                    <tr>
                                        <th class="px-3 py-2.5">Nama & Jenis</th>
                                        <th class="px-3 py-2.5">Kontak & Alamat</th>
                                        <th class="px-3 py-2.5 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-soft">
                                    @foreach($suppliers as $s)
                                        <tr class="hover:bg-surface-light/40 transition-colors">
                                            <td class="px-3 py-2.5">
                                                <div class="font-semibold text-near-black">{{ $s->name }}</div>
                                                <div class="text-[11px] text-secondary-gray">{{ $s->material_type ?? 'Umum' }}</div>
                                            </td>
                                            <td class="px-3 py-2.5">
                                                <div class="text-near-black font-medium">{{ $s->phone ?? '-' }}</div>
                                                <div class="text-[11px] text-secondary-gray line-clamp-1">{{ $s->address ?? '-' }}</div>
                                            </td>
                                            <td class="px-3 py-2.5 text-right whitespace-nowrap">
                                                <div class="flex items-center justify-end gap-1.5">
                                                    <button type="button"
                                                            onclick='editSupplier(@json($s))'
                                                            class="px-2.5 py-1 rounded bg-surface-light hover:bg-border-soft text-near-black text-[11px] font-semibold">
                                                        Edit
                                                    </button>
                                                    <form action="{{ route('bahan-baku.suppliers.destroy', $s->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus supplier {{ $s->name }}?')"
                                                          class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-50 hover:bg-red-100 text-error-red text-[11px] font-semibold">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-3 mt-4 border-t border-border-soft flex justify-end shrink-0">
                <button type="button" onclick="closeAllModals()" class="btn-outline-dark min-h-[38px] px-5 py-1.5 text-xs">
                    Selesai
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script defer src="{{ asset('js/materials.js') }}"></script>
@endpush
