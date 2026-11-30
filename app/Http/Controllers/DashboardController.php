<?php

namespace App\Http\Controllers;

use App\Models\Capital;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();

        // 1. Modal Usaha Bersih
        $totalSetoran = (float) Capital::where('type', 'setoran')->sum('amount');
        $totalPenarikan = (float) Capital::where('type', 'penarikan')->sum('amount');
        $totalModal = $totalSetoran - $totalPenarikan;

        // 2. Pemasukan Hari Ini (real database query)
        $todayTx = Transaction::whereDate('created_at', $today)->get();
        $todayIncome = (float) $todayTx->sum('amount_paid');
        $todaySalesTotal = (float) $todayTx->sum('grand_total');
        $todayNotesCount = $todayTx->count();

        // 3. Pengeluaran Hari Ini & Bulan Ini
        $todayExpenses = (float) Expense::whereDate('expense_date', $today)->sum('amount');
        $monthSales = (float) Transaction::whereDate('created_at', '>=', $monthStart)->sum('grand_total');
        $monthExpenses = (float) Expense::whereDate('expense_date', '>=', $monthStart)->sum('amount');

        // 4. Total Piutang Belum Lunas
        $totalDebt = (float) Customer::sum('current_debt');
        $activeDebtorsCount = Customer::where('current_debt', '>', 0)->count();

        // 5. Laba Bersih Hari Ini
        $netProfit = $todayIncome - $todayExpenses;
        $profitMargin = $todayIncome > 0 ? round(($netProfit / $todayIncome) * 100, 1) : 0.0;

        // 6. 7-Day Cashflow Chart (100% real DB data, zero fabricated fallbacks)
        $chartDays = [];
        $dayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $maxChartValue = 1;
        for ($i = 6; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $dayIn = (float) Transaction::whereDate('created_at', $d)->sum('amount_paid');
            $dayOut = (float) Expense::whereDate('expense_date', $d)->sum('amount');
            $maxChartValue = max($maxChartValue, $dayIn, $dayOut);

            $chartDays[] = [
                'date' => $d->format('Y-m-d'),
                'day_name' => $dayLabels[$d->dayOfWeek],
                'is_today' => $d->isToday(),
                'income' => $dayIn,
                'expense' => $dayOut,
            ];
        }

        // 7. Produk Terlaris Bulan Ini (real aggregation from transaction_items)
        $topProducts = TransactionItem::select(
                'product_id',
                'product_name',
                DB::raw('SUM(quantity) as qty_sold'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->whereDate('created_at', '>=', $monthStart)
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sales')
            ->limit(4)
            ->get();

        // 8. Piutang Jatuh Tempo Terdekat
        $urgentDebts = Customer::where('current_debt', '>', 0)
            ->with(['transactions' => function ($q) {
                $q->where('payment_status', '!=', 'paid')
                  ->whereNotNull('due_date')
                  ->orderBy('due_date', 'asc');
            }])
            ->get()
            ->sortBy(function ($c) {
                $earliest = $c->transactions->first();
                return $earliest ? $earliest->due_date->format('Y-m-d') : '9999-12-31';
            })
            ->take(4)
            ->values();

        // 9. Peringatan Stok Bahan Baku Menipis & Pesanan Aktif (sesuai Flowchart Proses Bisnis)
        $lowStockMaterials = RawMaterial::with('defaultSupplier')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get();

        $activeOrders = RawMaterialOrder::with('supplier')
            ->whereIn('status', ['dipesan', 'dikirim'])
            ->orderBy('order_date', 'desc')
            ->limit(4)
            ->get();

        return view('dashboard.index', compact(
            'today',
            'totalModal',
            'todayIncome',
            'todaySalesTotal',
            'todayNotesCount',
            'todayExpenses',
            'monthSales',
            'monthExpenses',
            'totalDebt',
            'activeDebtorsCount',
            'netProfit',
            'profitMargin',
            'chartDays',
            'maxChartValue',
            'topProducts',
            'urgentDebts',
            'lowStockMaterials',
            'activeOrders'
        ));
    }
}
