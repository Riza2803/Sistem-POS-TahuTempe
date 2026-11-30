<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', 'all');
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::today()->format('Y-m-d'));

        $query = Expense::with('user')
            ->whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->orderBy('expense_date', 'desc')
            ->orderBy('id', 'desc');

        if ($category !== 'all' && !empty($category)) {
            $query->where('category', $category);
        }

        $expenses = $query->get();
        $totalExpenses = (float) $expenses->sum('amount');
        $categories = [
            'Bahan Baku Kedelai',
            'Kayu Bakar / Gas Boiler',
            'Ragi & Bumbu',
            'Daun Pisang & Kemasan',
            'Operasional & Listrik',
            'Gaji Pegawai',
            'Lainnya',
        ];

        return view('expense.index', compact(
            'expenses',
            'totalExpenses',
            'categories',
            'category',
            'startDate',
            'endDate'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:200',
            'amount' => 'required|numeric|min:1000',
            'supplier' => 'nullable|string|max:150',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user() ?? \App\Models\User::first();

        Expense::create([
            'user_id' => $user?->id,
            'expense_date' => $validated['expense_date'],
            'category' => $validated['category'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'supplier' => $validated['supplier'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'expense_date' => 'required|date',
            'category' => 'required|string|max:100',
            'title' => 'required|string|max:200',
            'amount' => 'required|numeric|min:1000',
            'supplier' => 'nullable|string|max:150',
            'notes' => 'nullable|string|max:500',
        ]);

        $expense->update($validated);

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->route('pengeluaran.index')->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}
