<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');
        $categoryId = $request->query('category_id', 'all');

        $query = Product::with('category')->withCount('transactionItems')->orderBy('id');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($categoryId !== 'all' && !empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->get();
        $categories = Category::orderBy('name')->get();
        $totalProducts = Product::count();
        $lowStockCount = Product::where('stock', '<=', 20)->count();
        $totalStockUnits = Product::sum('stock');

        return view('product.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'totalProducts',
            'lowStockCount',
            'totalStockUnits'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:products,code',
            'name' => 'required|string|max:150',
            'category_id' => 'nullable|exists:categories,id',
            'unit' => 'required|string|max:40',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'daily_production' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $category = !empty($validated['category_id']) ? Category::find($validated['category_id']) : null;

        Product::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'image_path' => $imagePath,
            'category_id' => $validated['category_id'] ?? null,
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'] ?? 0,
            'stock' => $validated['stock'],
            'daily_production' => $validated['daily_production'] ?? 0,
            'tag_name' => $category?->name ?? 'Umum',
            'tag_color' => 'neutral',
            'is_active' => true,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:products,code,' . $product->id,
            'name' => 'required|string|max:150',
            'category_id' => 'nullable|exists:categories,id',
            'unit' => 'required|string|max:40',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'daily_production' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $imagePath = $product->image_path;

        if ($request->boolean('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $category = !empty($validated['category_id']) ? Category::find($validated['category_id']) : null;

        $product->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'image_path' => $imagePath,
            'category_id' => $validated['category_id'] ?? null,
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'] ?? 0,
            'stock' => $validated['stock'],
            'daily_production' => $validated['daily_production'] ?? 0,
            'tag_name' => $category?->name ?? $product->tag_name,
        ]);

        return redirect()->route('produk.index')->with('success', 'Data produk ' . $product->name . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Sesuai Class Diagram: cekPemakaianProduk(idProduk)
        $isUsedInSales = TransactionItem::where('product_id', $product->id)->exists();
        if ($isUsedInSales) {
            return redirect()->route('produk.index')->with(
                'error',
                'Produk "' . $product->name . '" tidak dapat dihapus karena sudah tercatat pada riwayat penjualan.'
            );
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
