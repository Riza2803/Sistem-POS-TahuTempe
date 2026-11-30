@extends('layouts.app')

@section('title', 'Kelola Modal')
@section('page_title', 'Kelola Modal Usaha')
@section('page_subtitle', 'Catat setoran dan penarikan modal pemilik untuk operasional pabrik.')

@section('top_actions')
    <button type="button"
            onclick="document.getElementById('modal-add-capital').classList.remove('hidden')"
            class="btn-brand min-h-[44px] px-5 py-2.5 text-sm">
        Catat Modal Baru
    </button>
@endsection

@section('content')
    <!-- Summary Strip -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Modal Bersih Berjalan</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">
                Rp {{ number_format($totalModal, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-1">Total setoran dikurangi penarikan</p>
        </article>
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Setoran Modal</p>
            <p class="text-[26px] font-bold text-near-black number-mono mt-2 heading-display">
                Rp {{ number_format($totalSetoran, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-1">Akumulasi dana masuk dari pemilik</p>
        </article>
        <article class="airbnb-card p-6">
            <p class="text-xs font-semibold text-secondary-gray uppercase tracking-wider">Total Penarikan (Prive)</p>
            <p class="text-[26px] font-bold text-error-red number-mono mt-2 heading-display">
                Rp {{ number_format($totalPenarikan, 0, ',', '.') }}
            </p>
            <p class="text-xs text-secondary-gray mt-1">Akumulasi pengambilan modal</p>
        </article>
    </section>

    <!-- Filter Bar -->
    <div class="flex flex-wrap items-center gap-2 mb-5">
        @foreach(['all' => 'Semua', 'setoran' => 'Setoran', 'penarikan' => 'Penarikan'] as $key => $label)
            <a href="{{ route('modal.index', ['type' => $key]) }}"
               class="inline-flex items-center min-h-[44px] px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $typeFilter === $key ? 'bg-near-black text-white' : 'bg-surface-light text-near-black hover:bg-border-soft' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Capital Ledger Table -->
    <section class="airbnb-card overflow-hidden">
        @if($capitals->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-semibold text-near-black">Belum ada catatan modal untuk filter ini</p>
                <p class="text-sm text-secondary-gray mt-1">Klik tombol "Catat Modal Baru" untuk menambahkan setoran atau penarikan modal.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-light/70 border-b border-border-soft text-xs font-semibold text-secondary-gray">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Dicatat Oleh</th>
                            <th class="px-6 py-4 text-right">Jumlah</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-soft">
                        @foreach($capitals as $cap)
                            <tr class="hover:bg-surface-light/40">
                                <td class="px-6 py-4 number-mono text-secondary-gray whitespace-nowrap">
                                    {{ $cap->capital_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-[14px] text-xs font-semibold {{ $cap->type === 'setoran' ? 'bg-surface-light text-near-black' : 'bg-red-50 text-error-red' }}">
                                        {{ ucfirst($cap->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-near-black">{{ $cap->description }}</td>
                                <td class="px-6 py-4 text-secondary-gray">{{ $cap->user->name ?? 'Pemilik' }}</td>
                                <td class="px-6 py-4 text-right number-mono font-semibold {{ $cap->type === 'setoran' ? 'text-near-black' : 'text-error-red' }} whitespace-nowrap">
                                    {{ $cap->type === 'penarikan' ? '- ' : '' }}Rp {{ number_format($cap->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <form action="{{ route('modal.destroy', $cap->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan modal ini?')">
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

    <!-- Modal: Add Capital -->
    <div id="modal-add-capital" data-modal class="fixed inset-0 z-50 hidden bg-black/45 flex items-center justify-center p-4">
        <div class="airbnb-card w-full max-w-lg p-6 sm:p-7">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-semibold text-near-black heading-feature">Catat Modal Usaha</h2>
                <button type="button" onclick="document.getElementById('modal-add-capital').classList.add('hidden')" aria-label="Tutup dialog" class="w-10 h-10 rounded-full bg-surface-light flex items-center justify-center text-near-black">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('modal.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="capital_date" class="block text-xs font-semibold text-near-black mb-1.5">Tanggal</label>
                        <input id="capital_date" name="capital_date" type="date" required value="{{ now()->format('Y-m-d') }}" class="input-airbnb">
                    </div>
                    <div>
                        <label for="capital_type" class="block text-xs font-semibold text-near-black mb-1.5">Jenis Transaksi</label>
                        <select id="capital_type" name="type" required class="input-airbnb">
                            <option value="setoran">Setoran Modal</option>
                            <option value="penarikan">Penarikan (Prive)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="capital_amount" class="block text-xs font-semibold text-near-black mb-1.5">Jumlah (Rp)</label>
                    <input id="capital_amount" name="amount" type="number" min="1000" step="1000" required placeholder="Contoh: 5000000" class="input-airbnb number-mono">
                </div>
                <div>
                    <label for="capital_desc" class="block text-xs font-semibold text-near-black mb-1.5">Keterangan</label>
                    <input id="capital_desc" name="description" type="text" required placeholder="Contoh: Tambahan modal pembelian kedelai" class="input-airbnb">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-add-capital').classList.add('hidden')" class="btn-outline-dark min-h-[44px] px-5 py-2 text-sm">Batal</button>
                    <button type="submit" class="btn-primary-dark min-h-[44px] px-6 py-2 text-sm">Simpan Modal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
