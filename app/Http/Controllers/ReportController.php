<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\DebtPayment;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'penjualan');
        if (!in_array($tab, ['penjualan', 'pengeluaran', 'piutang'], true)) {
            $tab = 'penjualan';
        }

        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::today()->format('Y-m-d'));
        $categoryId = $request->query('category_id', 'all');

        $categories = Category::orderBy('name')->get();

        // 1. Real Penjualan in period
        $transactions = Transaction::with(['customer', 'items'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalOmset = (float) $transactions->sum('grand_total');
        $totalTunaiMasuk = (float) $transactions->sum('amount_paid');

        // 2. Real Pengeluaran in period
        $expenses = Expense::with('user')
            ->whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->orderBy('expense_date', 'desc')
            ->get();

        $totalBahanBaku = (float) $expenses->sum('amount');

        // 3. Real Piutang & Pelunasan in period
        $debtPayments = DebtPayment::with('customer')
            ->whereDate('payment_date', '>=', $startDate)
            ->whereDate('payment_date', '<=', $endDate)
            ->orderBy('payment_date', 'desc')
            ->get();

        $totalPiutangTertagih = (float) $debtPayments->sum('amount_paid');
        $customersWithDebt = Customer::where('current_debt', '>', 0)
            ->with(['transactions' => function ($q) {
                $q->where('payment_status', '!=', 'paid')->orderBy('due_date');
            }])
            ->orderByDesc('current_debt')
            ->get();
        $totalSisaPiutang = (float) $customersWithDebt->sum('current_debt');

        // 4. Laba Bersih & Margin (real)
        $labaBersih = $totalOmset - $totalBahanBaku;
        $netMargin = $totalOmset > 0 ? round(($labaBersih / $totalOmset) * 100, 1) : 0.0;

        // 5. Real Product Sales Breakdown
        $productQuery = Product::query();
        if ($categoryId !== 'all' && !empty($categoryId)) {
            $productQuery->where('category_id', $categoryId);
        }

        $productBreakdown = $productQuery->get()->map(function ($product) use ($startDate, $endDate) {
            $items = TransactionItem::where('product_id', $product->id)
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->get();

            $soldQty = (int) $items->sum('quantity');
            $omset = (float) $items->sum('subtotal');
            $hpp = $soldQty * (float) $product->cost_price;

            return [
                'id' => $product->id,
                'name' => $product->name,
                'unit' => $product->unit,
                'price' => $product->price,
                'tag_name' => $product->tag_name,
                'qty_sold' => $soldQty,
                'total_omset' => $omset,
                'gross_profit' => $omset - $hpp,
            ];
        })->sortByDesc('total_omset')->values();

        $totalItemsSold = $productBreakdown->sum('qty_sold');

        return view('report.index', compact(
            'tab',
            'startDate',
            'endDate',
            'categoryId',
            'categories',
            'transactions',
            'expenses',
            'debtPayments',
            'customersWithDebt',
            'totalOmset',
            'totalTunaiMasuk',
            'totalBahanBaku',
            'totalPiutangTertagih',
            'totalSisaPiutang',
            'labaBersih',
            'netMargin',
            'totalItemsSold',
            'productBreakdown'
        ));
    }

    public function print(Request $request)
    {
        $type = $request->query('type', 'penjualan');
        if (!in_array($type, ['penjualan', 'pengeluaran', 'piutang', 'ringkasan'], true)) {
            $type = 'penjualan';
        }

        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::today()->format('Y-m-d'));

        $transactions = Transaction::with(['customer', 'items'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $expenses = Expense::whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->orderBy('expense_date', 'desc')
            ->get();

        $debtPayments = DebtPayment::with('customer')
            ->whereDate('payment_date', '>=', $startDate)
            ->whereDate('payment_date', '<=', $endDate)
            ->orderBy('payment_date', 'desc')
            ->get();

        $customersWithDebt = Customer::where('current_debt', '>', 0)
            ->orderByDesc('current_debt')
            ->get();

        $totalOmset = (float) $transactions->sum('grand_total');
        $totalBahanBaku = (float) $expenses->sum('amount');
        $totalPiutangTertagih = (float) $debtPayments->sum('amount_paid');
        $totalSisaPiutang = (float) $customersWithDebt->sum('current_debt');
        $labaBersih = $totalOmset - $totalBahanBaku;
        $netMargin = $totalOmset > 0 ? round(($labaBersih / $totalOmset) * 100, 1) : 0.0;

        $productBreakdown = Product::all()->map(function ($p) use ($startDate, $endDate) {
            $items = TransactionItem::where('product_id', $p->id)
                ->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->get();
            $qty = (int) $items->sum('quantity');

            return [
                'name' => $p->name,
                'unit' => $p->unit,
                'price' => $p->price,
                'tag_name' => $p->tag_name,
                'qty_sold' => $qty,
                'total_omset' => (float) $items->sum('subtotal'),
            ];
        })->filter(fn ($row) => $row['qty_sold'] > 0)->values();

        return view('report.print', compact(
            'type',
            'startDate',
            'endDate',
            'transactions',
            'expenses',
            'debtPayments',
            'customersWithDebt',
            'totalOmset',
            'totalBahanBaku',
            'totalPiutangTertagih',
            'totalSisaPiutang',
            'labaBersih',
            'netMargin',
            'productBreakdown'
        ));
    }
}
