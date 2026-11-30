<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $products = Product::where('is_active', true)->with('category')->get();
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        
        // Generate draft invoice no
        $todayStr = now()->format('Ymd');
        $countToday = Transaction::whereDate('created_at', now())->count() + 1;
        $draftInvoiceNo = sprintf('#MO-%s-%03d', $todayStr, $countToday);

        return view('pos.index', compact('categories', 'products', 'customers', 'draftInvoiceNo'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_type' => 'required|in:cash,piutang,qris,transfer',
            'customer_id' => 'nullable|exists:customers,id',
            'discount' => 'nullable|numeric|min:0',
            'cash_amount' => 'nullable|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $user = Auth::user() ?? \App\Models\User::first();
            $itemsData = $request->input('items');
            $paymentType = $request->input('payment_type');
            $customerId = $request->input('customer_id');
            $discount = (float) $request->input('discount', 0);
            $cashAmount = (float) $request->input('cash_amount', 0);
            $dueDate = $request->input('due_date');
            $notes = $request->input('notes');

            // Find customer
            $customer = $customerId ? Customer::find($customerId) : null;
            $customerName = $customer ? $customer->name : 'Pembeli Umum / Langsung';

            // Calculate Subtotal & Verify Stock
            $subtotal = 0;
            $itemsToInsert = [];

            foreach ($itemsData as $item) {
                $product = Product::lockForUpdate()->find($item['id']);
                $qty = (int) $item['quantity'];
                $itemSubtotal = $product->price * $qty;
                $subtotal += $itemSubtotal;

                // Reduce stock
                $product->stock = max(0, $product->stock - $qty);
                $product->save();

                $itemsToInsert[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'cost_price' => $product->cost_price,
                    'quantity' => $qty,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $grandTotal = max(0, $subtotal - $discount);

            // Invoice number
            $todayStr = now()->format('Ymd');
            $countToday = Transaction::whereDate('created_at', now())->count() + 1;
            $invoiceNo = sprintf('MO-%s-%03d', $todayStr, $countToday);

            // Payment specifics
            $changeAmount = 0;
            $amountPaid = 0;
            $balanceDue = 0;
            $paymentStatus = 'paid';

            if ($paymentType === 'cash') {
                if ($cashAmount < $grandTotal) {
                    $cashAmount = $grandTotal; // fallback for exact payment
                }
                $amountPaid = $grandTotal;
                $changeAmount = max(0, $cashAmount - $grandTotal);
                $balanceDue = 0;
                $paymentStatus = 'paid';
            } elseif ($paymentType === 'piutang') {
                if (!$customer) {
                    throw new \Exception('Untuk pembayaran Bon / Piutang, silakan pilih warung langganan.');
                }
                $amountPaid = 0;
                $balanceDue = $grandTotal;
                $changeAmount = 0;
                $paymentStatus = 'unpaid';

                // Default due date: 7 days if not set
                if (!$dueDate) {
                    $dueDate = Carbon::today()->addDays(7)->format('Y-m-d');
                }

                // Increase customer's current debt
                $customer->current_debt += $grandTotal;
                $customer->save();
            } else { // QRIS or Transfer
                $amountPaid = $grandTotal;
                $balanceDue = 0;
                $changeAmount = 0;
                $paymentStatus = 'paid';
            }

            $transaction = Transaction::create([
                'invoice_no' => $invoiceNo,
                'customer_id' => $customer ? $customer->id : null,
                'customer_name' => $customerName,
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'payment_type' => $paymentType,
                'payment_status' => $paymentStatus,
                'amount_paid' => $amountPaid,
                'balance_due' => $balanceDue,
                'change_amount' => $changeAmount,
                'due_date' => $dueDate,
                'notes' => $notes,
            ]);

            foreach ($itemsToInsert as $it) {
                $it['transaction_id'] = $transaction->id;
                TransactionItem::create($it);
            }

            $transaction->load(['items', 'customer']);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil disimpan dan nota diterbitkan.',
                    'transaction' => $transaction,
                ]);
            }

            return redirect()->route('kasir.nota', $transaction->id)->with('success', 'Transaksi berhasil disimpan.');
        });
    }

    public function showReceipt($id)
    {
        $transaction = Transaction::with(['items', 'customer', 'user'])->findOrFail($id);
        return view('pos.receipt', compact('transaction'));
    }
}
