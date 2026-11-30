<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DebtPayment;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReceivableController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $search = $request->query('q');

        $query = Customer::where('is_active', true)
            ->with(['transactions' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }, 'debtPayments' => function ($q) {
                $q->orderBy('payment_date', 'desc');
            }]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('market_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $allCustomers = $query->get();

        // Calculate statuses & filter
        $today = Carbon::today();
        $filteredCustomers = $allCustomers->filter(function ($customer) use ($statusFilter, $today) {
            $status = $customer->debt_status;
            if ($statusFilter === 'all') return true;
            if ($statusFilter === 'jatuh_tempo') return $status === 'jatuh_tempo';
            if ($statusFilter === 'besok_tempo') return $status === 'besok_tempo';
            if ($statusFilter === 'belum_jatuh') return $status === 'belum_jatuh' && $customer->current_debt > 0;
            if ($statusFilter === 'lunas') return $status === 'lunas';
            return true;
        });

        // Metrics
        $totalDebt = Customer::sum('current_debt');
        $dueTodayCount = $allCustomers->filter(fn($c) => $c->debt_status === 'jatuh_tempo')->count();
        $dueTodayAmount = $allCustomers->filter(fn($c) => $c->debt_status === 'jatuh_tempo')->sum('current_debt');
        $totalActiveDebtors = Customer::where('current_debt', '>', 0)->count();

        return view('receivable.index', [
            'customers' => $filteredCustomers,
            'totalDebt' => $totalDebt,
            'dueTodayCount' => $dueTodayCount,
            'dueTodayAmount' => $dueTodayAmount,
            'totalActiveDebtors' => $totalActiveDebtors,
            'currentFilter' => $statusFilter,
            'search' => $search,
            'allCustomerList' => Customer::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function storeDebt(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:1000',
            'due_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $customer = Customer::findOrFail($request->customer_id);
            $amount = (float) $request->amount;
            $user = Auth::user() ?? \App\Models\User::first();

            $todayStr = now()->format('Ymd');
            $countToday = Transaction::whereDate('created_at', now())->count() + 1;
            $invoiceNo = sprintf('MO-%s-%03d', $todayStr, $countToday);

            Transaction::create([
                'invoice_no' => $invoiceNo,
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'user_id' => $user->id,
                'subtotal' => $amount,
                'discount' => 0,
                'grand_total' => $amount,
                'payment_type' => 'piutang',
                'payment_status' => 'unpaid',
                'amount_paid' => 0,
                'balance_due' => $amount,
                'change_amount' => 0,
                'due_date' => $request->due_date,
                'notes' => $request->notes ?? 'Pencatatan Bon / Piutang Manual',
            ]);

            $customer->current_debt += $amount;
            $customer->save();

            return redirect()->route('piutang.index')->with('success', 'Piutang baru untuk ' . $customer->name . ' berhasil dicatat.');
        });
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount_paid' => 'required|numeric|min:1000',
            'payment_method' => 'required|in:cash,transfer,qris',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $customer = Customer::findOrFail($request->customer_id);
            $payAmount = (float) $request->amount_paid;
            $user = Auth::user() ?? \App\Models\User::first();

            $todayStr = now()->format('Ymd');
            $countToday = DebtPayment::whereDate('created_at', now())->count() + 1;
            $receiptNo = sprintf('KW-%s-%03d', $todayStr, $countToday);

            // Deduct customer debt
            $customer->current_debt = max(0, $customer->current_debt - $payAmount);
            $customer->save();

            // Settle unpaid transactions proportionally
            $unpaidTx = Transaction::where('customer_id', $customer->id)
                ->where('payment_status', '!=', 'paid')
                ->orderBy('created_at', 'asc')
                ->get();

            $remainingToApply = $payAmount;
            foreach ($unpaidTx as $tx) {
                if ($remainingToApply <= 0) break;

                $needed = $tx->balance_due > 0 ? $tx->balance_due : $tx->grand_total;
                if ($remainingToApply >= $needed) {
                    $tx->amount_paid += $needed;
                    $tx->balance_due = 0;
                    $tx->payment_status = 'paid';
                    $remainingToApply -= $needed;
                } else {
                    $tx->amount_paid += $remainingToApply;
                    $tx->balance_due -= $remainingToApply;
                    $tx->payment_status = 'partial';
                    $remainingToApply = 0;
                }
                $tx->save();
            }

            $payment = DebtPayment::create([
                'customer_id' => $customer->id,
                'transaction_id' => $unpaidTx->first()?->id,
                'receipt_no' => $receiptNo,
                'amount_paid' => $payAmount,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'received_by' => $user->name,
                'notes' => $request->notes,
            ]);

            return redirect()->route('piutang.index')->with('success', 'Pembayaran piutang sebesar Rp ' . number_format($payAmount, 0, ',', '.') . ' dari ' . $customer->name . ' berhasil dicatat!');
        });
    }
}
