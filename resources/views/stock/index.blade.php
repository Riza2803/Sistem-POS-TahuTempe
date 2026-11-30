@extends('layouts.app')

@section('title', 'Stok Bahan Baku & Manajemen Produk')

@section('page_title', 'Stok Bahan Baku & Manajemen Produk')
@section('page_subtitle', 'Pantau persediaan kedelai, ragi, daun pisang, dan kapasitas stok produksi harian')

@section('top_actions')
    <button type="button" 
            onclick="openModalMaterial()"
            class="bg-[#D97706] hover:bg-[#B45309] text-white text-xs font-bold px-4 py-2 rounded-lg flex items-center gap-1.5 shadow-xs transition-all hover:shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>+ Catat Belanja Bahan Baku</span>
    </button>
@endsection

@section('content')
<div class="space-y-6">

    <!-- 1. RAW MATERIALS INVENTORY -->
    <div class="bg-white rounded-xl border border-[#E8E8E8] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#F0F0F0] flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-[#202020]">Persediaan Bahan Baku Utama Pabrik</h3>
                <p class="text-xs text-[#828282]">Bahan kedelai, ragi, bumbu rendam, dan pembungkus daun alami</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#DCFCE7] text-[#166534]">
                Produksi Berjalan Normal
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-5">
            @foreach($materials as $mat)
                @php
                    $isLow = $mat['stock'] <= $mat['min_stock'];
                @endphp
                <div class="p-4 rounded-xl border {{ $isLow ? 'bg-[#FEF2F2] border-[#FCA5A5]' : 'bg-[#FAF8F5] border-[#E8E8E8]' }} flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $isLow ? 'text-[#DC2626]' : 'text-[#828282]' }}">
                                {{ $mat['status'] }}
                            </span>
                            <span class="text-xs text-[#828282]">Min: {{ $mat['min_stock'] }}</span>
                        </div>
                        <h4 class="text-sm font-bold text-[#202020] mb-2">{{ $mat['name'] }}</h4>
                    </div>

                    <div class="pt-3 border-t {{ $isLow ? 'border-[#FCA5A5]' : 'border-[#E8E8E8]' }} flex items-baseline justify-between">
                        <div>
                            <span class="text-2xl font-extrabold {{ $isLow ? 'text-[#DC2626]' : 'text-[#202020]' }} number-mono">
                                {{ $mat['stock'] }}
                            </span>
                            <span class="text-xs text-[#828282]"> {{ $mat['unit'] }}</span>
                        </div>
                        <div class="text-[11px] text-[#828282]">
                            ~Rp {{ number_format($mat['price_per_unit'], 0, ',', '.') }}/{{ $mat['unit'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2. FINISHED PRODUCTS STOCKS & PRICE EDIT -->
    <div class="bg-white rounded-xl border border-[#E8E8E8] shadow-xs overflow-hidden">
        <div class="p-5 border-b border-[#F0F0F0]">
            <h3 class="text-base font-bold text-[#202020]">Kapasitas Stok Produk Siap Jual</h3>
            <p class="text-xs text-[#828282]">Pantau stok matang di etalase kasir dan perbarui harga jual per unit</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAF8F5] border-b border-[#E8E8E8] text-[11px] font-bold text-[#828282] uppercase tracking-wider">
                        <th class="py-3 px-5">Kode</th>
                        <th class="py-3 px-5">Nama Produk</th>
                        <th class="py-3 px-5">Kategori &amp; Varian</th>
                        <th class="py-3 px-5">Harga Jual</th>
                        <th class="py-3 px-5">Modal (HPP)</th>
                        <th class="py-3 px-5">Sisa Stok</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0F0F0] text-xs">
                    @foreach($products as $p)
                        <tr class="hover:bg-[#FAF8F5] transition-colors">
                            <td class="py-4 px-5 font-mono text-[#828282] font-semibold">{{ $p->code }}</td>
                            <td class="py-4 px-5 font-bold text-[#202020]">{{ $p->name }}</td>
                            <td class="py-4 px-5">
                                @if($p->tag_name === 'Tahu Kuning')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#FEF3C7] text-[#92400E]">
                                        Tahu Kuning
                                    </span>
                                @elseif($p->tag_name === 'Tempe Daun')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#DCFCE7] text-[#166534]">
                                        Tempe Daun
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#F3EDE2] text-[#78350F]">
                                        {{ $p->tag_name ?? 'Olahan' }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 font-mono font-bold text-[#202020]">
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5 font-mono text-[#828282]">
                                Rp {{ number_format($p->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-bold font-mono text-sm {{ $p->stock < 50 ? 'text-[#DC2626]' : 'text-[#15803D]' }}">
                                    {{ $p->stock }}
                                </span>
                                <span class="text-[#828282] text-xs"> {{ $p->unit }}</span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <button type="button" 
                                        onclick="openModalEditStock({{ $p->id }}, '{{ addslashes($p->name) }}', {{ $p->stock }}, {{ $p->price }})"
                                        class="px-3 py-1 rounded bg-[#F5F5F5] hover:bg-[#E8E8E8] text-[#202020] text-xs font-semibold transition-colors">
                                    Ubah Stok/Harga
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL BELANJA BAHAN BAKU -->
<div id="modal-material" class="fixed inset-0 bg-black/60 backdrop-blur-xs hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-2xl relative">
        <button type="button" onclick="closeModalMaterial()" class="absolute top-4 right-4 text-[#828282] hover:text-black text-lg">✕</button>

        <h3 class="text-base font-bold text-[#202020] mb-1">Catat Pembelian Bahan Baku</h3>
        <p class="text-xs text-[#828282] mb-4">Pengeluaran belanja akan otomatis masuk ke laporan beban produksi.</p>

        <form action="{{ route('stok.purchase') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Kategori Bahan:</label>
                <select name="category" required class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-xs font-medium focus:outline-none">
                    <option value="Bahan Baku Kedelai">Bahan Baku Kedelai</option>
                    <option value="Ragi & Bumbu Perendam">Ragi &amp; Bumbu Perendam</option>
                    <option value="Daun Pisang Pembungkus">Daun Pisang Pembungkus</option>
                    <option value="Kayu Bakar & Gas Boiler">Kayu Bakar &amp; Gas Boiler</option>
                    <option value="Garam & Biang Tahu">Garam &amp; Biang Tahu</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Nama / Keterangan Pembelian:</label>
                <input type="text" name="title" required placeholder="Contoh: Kedelai 5 Karung 50kg Cap Bola" class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-xs font-medium">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Total Biaya Belanja (Rp):</label>
                <input type="number" name="amount" required min="1000" step="1000" placeholder="Contoh: 3100000" class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-sm font-bold font-mono text-[#D97706]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Pemasok / Toko:</label>
                <input type="text" name="supplier" placeholder="Contoh: Toko Sumber Pangan Pasar Induk" class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-xs font-medium">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Tanggal Pembelian:</label>
                <input type="date" name="expense_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-xs font-semibold">
            </div>

            <div class="pt-2 flex gap-3">
                <button type="button" onclick="closeModalMaterial()" class="flex-1 py-2.5 rounded-lg bg-[#F5F5F5] text-xs font-bold text-[#4D4D4D]">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-lg bg-[#D97706] hover:bg-[#B45309] text-xs font-bold text-white shadow-xs">
                    Simpan Belanja
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL UBAH STOK & HARGA PRODUK -->
<div id="modal-edit-stock" class="fixed inset-0 bg-black/60 backdrop-blur-xs hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-sm w-full p-6 shadow-2xl relative">
        <button type="button" onclick="closeModalEditStock()" class="absolute top-4 right-4 text-[#828282] hover:text-black text-lg">✕</button>

        <h3 class="text-base font-bold text-[#202020] mb-1">Ubah Stok &amp; Harga Produk</h3>
        <p class="text-xs text-[#828282] mb-4" id="edit-product-name">-</p>

        <form id="form-edit-product" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Stok Tersedia:</label>
                <input type="number" name="stock" id="edit-stock-input" required min="0" class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-sm font-bold font-mono text-[#202020]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#4D4D4D] mb-1">Harga Jual per Unit (Rp):</label>
                <input type="number" name="price" id="edit-price-input" required min="0" step="500" class="w-full px-3 py-2 bg-white border border-[#E8E8E8] rounded-lg text-sm font-bold font-mono text-[#D97706]">
            </div>

            <div class="pt-2 flex gap-3">
                <button type="button" onclick="closeModalEditStock()" class="flex-1 py-2.5 rounded-lg bg-[#F5F5F5] text-xs font-bold text-[#4D4D4D]">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-lg bg-[#15803D] hover:bg-[#166534] text-xs font-bold text-white shadow-xs">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModalMaterial() {
        document.getElementById('modal-material').classList.remove('hidden');
    }
    function closeModalMaterial() {
        document.getElementById('modal-material').classList.add('hidden');
    }

    function openModalEditStock(id, name, stock, price) {
        document.getElementById('edit-product-name').innerText = name;
        document.getElementById('edit-stock-input').value = stock;
        document.getElementById('edit-price-input').value = price;
        document.getElementById('form-edit-product').action = `/stok/product/${id}`;
        document.getElementById('modal-edit-stock').classList.remove('hidden');
    }
    function closeModalEditStock() {
        document.getElementById('modal-edit-stock').classList.add('hidden');
    }
</script>
@endpush
