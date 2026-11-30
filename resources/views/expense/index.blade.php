@extends('layouts.app')

@section('title', 'Kelola Pengeluaran')
@section('page_title', 'Kelola Pengeluaran Usaha')
@section('page_subtitle', 'Catat biaya bahan baku kedelai, kayu bakar, ragi, dan operasional harian pabrik.')

@section('top_actions')
    <button type="button"
            onclick="document.getElementById('modal-add-expense').classList.remove('hidden')"
            class="btn-brand min-h-[44px] px-5 py-2.5 text-sm">
        Catat Pengeluaran
    </button>
@endsection

@section('content')
    <!-- Filter & Period Total -->
    <section class="airbnb-card p-6 mb-6 flex flex-col lg:flex-row lg:items-end justify-between gap-5">
        <form method="GET" action="{{ route('pengeluaran.index') }}" class="flex flex-wrap items-end gap-3 flex-1">
            <div>
                <label for="exp_start" class="block text-xs font-semibold text-secondary-gray mb-1">Dari Tanggal</label>
                <input id="exp_start" name="start_date" type="date" value="{{ $startDate }}" class="input-airbnb">
            </div>
            <div>
                <label for="exp_end" class="block text-xs font-semibold text-secondary-gray mb-1">Sampai Tanggal</label>
                <input id="exp_end" name="end_date" type="date" value="{{ $endDate }}" class="input-airbnb">
            </div>
            <div class="min-w-[180px]">
                <label for="exp_cat" class="block text-xs font-semibold text-secondary-gray mb-1">Kategori</label>
                <select id="exp_cat" name="category" class="input-airbnb">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary-dark min-h-[44px] px-5 py-2.5 text-sm">Filter</button>
        </form>

        <div class="lg:text-right border-t lg:border-t-0 pt-4 lg:pt-0 border-border-soft">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Pengeluaran Periode Ini</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-1 heading-display">
                Rp {{ number_format($totalExpenses, 0, ',', '.') }}
            </p>
        </div>
    </section>

    <!-- Expense List -->
    <section class="airbnb-card overflow-hidden">
        @if($expenses->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-near-black">Belum ada catatan pengeluaran pada periode ini</p>
                <p class="text-sm text-secondary-gray mt-1">Gunakan tombol "Catat Pengeluaran" untuk menambahkan biaya bahan baku atau operasional.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Uraian Pengeluaran</th>
                            <th class="px-6 py-4">Supplier / Pihak</th>
                            <th class="px-6 py-4 text-right">Nominal</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach($expenses as $expense)
                            <tr class="hover:bg-surface-light/40">
                                <td class="px-6 py-4 number-mono text-secondary-gray whitespace-nowrap">{{ $expense->expense_date->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-[14px] text-xs font-semibold bg-surface-light text-near-black">{{ $expense->category }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-near-black">{{ $expense->title }}</p>
                                    @if($expense->notes)
                                        <p class="text-xs text-secondary-gray mt-0.5">{{ $expense->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-secondary-gray">{{ $expense->supplier ?: '-' }}</td>
                                <td class="px-6 py-4 text-right number-mono font-semibold text-near-black whitespace-nowrap">
                                    Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <form action="{{ route('pengeluaran.destroy', $expense->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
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

    <!-- Modal: Add Expense -->
    <div id="modal-add-expense" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Catat Pengeluaran Baru</h2>
                <button type="button" onclick="document.getElementById('modal-add-expense').classList.add('hidden')" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('pengeluaran.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_exp_date" class="block text-xs font-semibold text-near-black mb-1.5">Tanggal</label>
                        <input id="new_exp_date" name="expense_date" type="date" required value="{{ now()->format('Y-m-d') }}" class="input-airbnb">
                    </div>
                    <div>
                        <label for="new_exp_cat" class="block text-xs font-semibold text-near-black mb-1.5">Kategori Pengeluaran</label>
                        <select id="new_exp_cat" name="category" required class="input-airbnb">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label for="new_exp_title" class="block text-xs font-semibold text-near-black mb-1.5">Uraian Pengeluaran</label>
                    <input id="new_exp_title" name="title" type="text" required placeholder="Contoh: Beli 5 karung kedelai impor" class="input-airbnb">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="new_exp_amount" class="block text-xs font-semibold text-near-black mb-1.5">Total Biaya (Rp)</label>
                        <input id="new_exp_amount" name="amount" type="number" min="1000" step="1000" required class="input-airbnb number-mono">
                    </div>
                    <div>
                        <label for="new_exp_supplier" class="block text-xs font-semibold text-near-black mb-1.5">Supplier (Opsional)</label>
                        <input id="new_exp_supplier" name="supplier" type="text" placeholder="Nama pemasok" class="input-airbnb">
                    </div>
                </div>
                <div>
                    <label for="new_exp_notes" class="block text-xs font-semibold text-near-black mb-1.5">Catatan</label>
                    <textarea id="new_exp_notes" name="notes" rows="2" class="input-airbnb"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-expense').classList.add('hidden')" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-primary-dark min-h-[44px] px-6 py-2 text-sm">Simpan Pengeluaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection
