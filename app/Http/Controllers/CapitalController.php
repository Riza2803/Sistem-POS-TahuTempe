<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CapitalController extends Controller
{
    public function index(Request $request)
    {
        $typeFilter = $request->query('type', 'all');

        $query = Capital::with('user')->orderBy('capital_date', 'desc')->orderBy('id', 'desc');
        if (in_array($typeFilter, ['setoran', 'penarikan'], true)) {
            $query->where('type', $typeFilter);
        }

        $capitals = $query->get();

        $totalSetoran = (float) Capital::where('type', 'setoran')->sum('amount');
        $totalPenarikan = (float) Capital::where('type', 'penarikan')->sum('amount');
        $totalModal = $totalSetoran - $totalPenarikan;

        return view('capital.index', compact(
            'capitals',
            'totalSetoran',
            'totalPenarikan',
            'totalModal',
            'typeFilter'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'capital_date' => 'required|date',
            'amount' => 'required|numeric|min:1000',
            'type' => 'required|in:setoran,penarikan',
            'description' => 'required|string|max:255',
        ]);

        $user = Auth::user() ?? \App\Models\User::first();

        Capital::create([
            'user_id' => $user?->id,
            'capital_date' => $validated['capital_date'],
            'amount' => $validated['amount'],
            'type' => $validated['type'],
            'description' => $validated['description'],
        ]);

        return redirect()->route('modal.index')->with('success', 'Data modal berhasil dicatat.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'capital_date' => 'required|date',
            'amount' => 'required|numeric|min:1000',
            'type' => 'required|in:setoran,penarikan',
            'description' => 'required|string|max:255',
        ]);

        $capital = Capital::findOrFail($id);
        $capital->update($validated);

        return redirect()->route('modal.index')->with('success', 'Data modal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $capital = Capital::findOrFail($id);
        $capital->delete();

        return redirect()->route('modal.index')->with('success', 'Data modal berhasil dihapus.');
    }
}
