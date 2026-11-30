<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('id')->get();
        
        $materials = [
            [
                'name' => 'Kedelai Impor Pilihan (Karung 50kg)',
                'stock' => 14,
                'unit' => 'karung',
                'min_stock' => 5,
                'status' => 'Aman',
                'price_per_unit' => 620000,
            ],
            [
                'name' => 'Ragi Tempe Tradisional Raprima',
                'stock' => 28,
                'unit' => 'pack (500g)',
                'min_stock' => 10,
                'status' => 'Aman',
                'price_per_unit' => 35000,
            ],
            [
                'name' => 'Kunyit Biang Segar (Pewarna Alami Tahu Kuning)',
                'stock' => 18,
                'unit' => 'kg',
                'min_stock' => 8,
                'status' => 'Aman',
                'price_per_unit' => 22000,
            ],
            [
                'name' => 'Daun Pisang Batu Segar (Bungkus Tempe)',
                'stock' => 6,
                'unit' => 'ikat besar',
                'min_stock' => 5,
                'status' => 'Perlu Restock',
                'price_per_unit' => 45000,
            ],
            [
                'name' => 'Kayu Bakar Kering / Gas Boiler',
                'stock' => 12,
                'unit' => 'ikat kayu / tabung',
                'min_stock' => 4,
                'status' => 'Aman',
                'price_per_unit' => 75000,
            ],
            [
                'name' => 'Garam Krosok & Biang Pengendap (Batu Tahu)',
                'stock' => 9,
                'unit' => 'karung 25kg',
                'min_stock' => 3,
                'status' => 'Aman',
                'price_per_unit' => 85000,
            ],
        ];

        $recentExpenses = Expense::orderBy('expense_date', 'desc')->take(6)->get();

        return view('stock.index', compact('products', 'materials', 'recentExpenses'));
    }

    public function storeMaterialPurchase(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'title' => 'required|string',
            'amount' => 'required|numeric|min:1000',
            'supplier' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        Expense::create([
            'category' => $request->category,
            'title' => $request->title,
            'amount' => $request->amount,
            'supplier' => $request->supplier ?? 'Pemasok Lokal',
            'expense_date' => $request->expense_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('stok.index')->with('success', 'Pembelian bahan baku berhasil dicatat ke pengeluaran usaha.');
    }

    public function updateProductStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($id);
        $product->stock = $request->stock;
        $product->price = $request->price;
        $product->save();

        return redirect()->route('stok.index')->with('success', 'Stok & harga ' . $product->name . ' diperbarui.');
    }
}
