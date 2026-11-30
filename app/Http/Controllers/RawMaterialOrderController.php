<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RawMaterialOrderController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'all');

        $materials = RawMaterial::with('defaultSupplier')->orderBy('id')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();

        $orderQuery = RawMaterialOrder::with(['supplier', 'rawMaterial', 'user'])
            ->orderBy('order_date', 'desc')
            ->orderBy('id', 'desc');

        if (in_array($statusFilter, ['dipesan', 'dikirim', 'diterima', 'dibatalkan'], true)) {
            $orderQuery->where('status', $statusFilter);
        }

        $orders = $orderQuery->get();
        $lowStockMaterials = $materials->filter(fn (RawMaterial $m) => $m->is_low_stock);
        $activeOrderCount = RawMaterialOrder::whereIn('status', ['dipesan', 'dikirim'])->count();

        return view('material.index', compact(
            'materials',
            'suppliers',
            'orders',
            'lowStockMaterials',
            'activeOrderCount',
            'statusFilter'
        ));
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'order_date' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'raw_material_id' => 'nullable|exists:raw_materials,id',
            'material_name' => 'nullable|string|max:150',
            'quantity' => 'required|numeric|min:0.5',
            'unit' => 'nullable|string|max:40',
            'estimated_cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $material = !empty($validated['raw_material_id'])
            ? RawMaterial::find($validated['raw_material_id'])
            : null;

        $materialName = $validated['material_name'] ?: ($material?->name ?? 'Bahan Baku');
        $unit = $validated['unit'] ?: ($material?->unit ?? 'unit');
        $user = Auth::user() ?? \App\Models\User::first();

        $todayStr = now()->format('Ymd');
        $countToday = RawMaterialOrder::whereDate('created_at', now())->count() + 1;
        $orderNo = sprintf('PO-%s-%03d', $todayStr, $countToday);

        RawMaterialOrder::create([
            'order_no' => $orderNo,
            'order_date' => $validated['order_date'],
            'supplier_id' => $validated['supplier_id'],
            'raw_material_id' => $material?->id,
            'material_name' => $materialName,
            'quantity' => $validated['quantity'],
            'unit' => $unit,
            'estimated_cost' => $validated['estimated_cost'],
            'status' => 'dipesan',
            'user_id' => $user?->id,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('bahan-baku.index')->with('success', 'Pesanan bahan baku ' . $orderNo . ' berhasil dibuat.');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:dipesan,dikirim,diterima,dibatalkan',
            'record_expense' => 'nullable|boolean',
        ]);

        return DB::transaction(function () use ($validated, $id) {
            $order = RawMaterialOrder::with(['rawMaterial', 'supplier'])->findOrFail($id);
            $previousStatus = $order->status;
            $newStatus = $validated['status'];

            $order->status = $newStatus;

            // Sesuai alur proses bisnis: saat bahan baku diterima pemilik, stok gudang otomatis bertambah
            if ($newStatus === 'diterima' && $previousStatus !== 'diterima') {
                $order->received_at = now();

                if ($order->rawMaterial) {
                    $order->rawMaterial->stock = (float) $order->rawMaterial->stock + (float) $order->quantity;
                    $order->rawMaterial->save();
                }

                if (!empty($validated['record_expense']) && (float) $order->estimated_cost > 0) {
                    $user = Auth::user() ?? \App\Models\User::first();
                    Expense::create([
                        'user_id' => $user?->id,
                        'category' => $order->rawMaterial?->category ?? 'Bahan Baku Kedelai',
                        'title' => 'Penerimaan ' . $order->material_name . ' (' . $order->quantity . ' ' . $order->unit . ')',
                        'amount' => $order->estimated_cost,
                        'expense_date' => now()->format('Y-m-d'),
                        'supplier' => $order->supplier?->name,
                        'notes' => 'Otomatis dari pesanan ' . $order->order_no,
                    ]);
                }
            }

            $order->save();

            return redirect()->route('bahan-baku.index')->with('success', 'Status pesanan ' . $order->order_no . ' diperbarui menjadi ' . strtoupper($newStatus) . '.');
        });
    }

    public function storeSupplier(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'material_type' => 'nullable|string|max:100',
        ]);

        Supplier::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'material_type' => $validated['material_type'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('bahan-baku.index')->with('success', 'Supplier bahan baku berhasil ditambahkan.');
    }

    public function updateSupplier(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'material_type' => 'nullable|string|max:100',
        ]);

        $supplier->update($validated);

        return redirect()->route('bahan-baku.index')->with('success', 'Data supplier ' . $supplier->name . ' berhasil diperbarui.');
    }

    public function destroySupplier($id)
    {
        $supplier = Supplier::findOrFail($id);

        // Periksa apakah supplier memiliki riwayat pesanan bahan baku
        if ($supplier->orders()->exists()) {
            return redirect()->route('bahan-baku.index')->with('error', 'Supplier ' . $supplier->name . ' tidak dapat dihapus karena memiliki riwayat pesanan bahan baku.');
        }

        // Nullify default_supplier_id jika terhubung ke master bahan baku
        $supplier->rawMaterials()->update(['default_supplier_id' => null]);
        $supplier->delete();

        return redirect()->route('bahan-baku.index')->with('success', 'Supplier ' . $supplier->name . ' berhasil dihapus.');
    }

    public function updateMaterialStock(Request $request, $id)
    {
        $validated = $request->validate([
            'stock' => 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $material = RawMaterial::findOrFail($id);
        $material->update($validated);

        return redirect()->route('bahan-baku.index')->with('success', 'Stok ' . $material->name . ' diperbarui.');
    }
}
