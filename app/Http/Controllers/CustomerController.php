<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $query = Customer::withCount('transactions')->orderBy('name');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('market_name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $customers = $query->get();
        $totalCustomers = Customer::count();
        $activeDebtors = Customer::where('current_debt', '>', 0)->count();
        $totalDebt = (float) Customer::sum('current_debt');

        return view('customer.index', compact(
            'customers',
            'search',
            'totalCustomers',
            'activeDebtors',
            'totalDebt'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'market_name' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:500',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        Customer::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'market_name' => $validated['market_name'] ?? null,
            'address' => $validated['address'] ?? $validated['market_name'] ?? null,
            'credit_limit' => $validated['credit_limit'] ?? 5000000,
            'current_debt' => 0,
            'is_active' => true,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'market_name' => 'nullable|string|max:150',
            'address' => 'nullable|string|max:500',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        $customer->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'market_name' => $validated['market_name'] ?? null,
            'address' => $validated['address'] ?? $validated['market_name'] ?? null,
            'credit_limit' => $validated['credit_limit'] ?? $customer->credit_limit,
        ]);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan ' . $customer->name . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        // Sesuai Class Diagram: cekPiutangPelanggan(idPelanggan)
        if ((float) $customer->current_debt > 0) {
            return redirect()->route('pelanggan.index')->with(
                'error',
                'Pelanggan "' . $customer->name . '" tidak dapat dihapus karena masih memiliki sisa piutang Rp ' . number_format((float) $customer->current_debt, 0, ',', '.') . '.'
            );
        }

        $customer->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
