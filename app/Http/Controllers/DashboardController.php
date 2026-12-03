<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Kartu ringkasan hari ini
        $today = now()->toDateString();
        $todaySales = Transaction::where('status', 'completed')
            ->whereDate('created_at', $today);
        $todayOmset = (clone $todaySales)->sum('total');
        $todayProfit = (clone $todaySales)->sum('profit');
        $todayCount = (clone $todaySales)->count();
        $monthOmset = Transaction::where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        // Grafik omset, modal, profit per bulan (12 bulan terakhir)
        $monthly = Transaction::where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw("strftime('%Y-%m', created_at) as bulan"),
                DB::raw('SUM(total) as omset'),
                DB::raw('SUM(total_cost) as modal'),
                DB::raw('SUM(profit) as profit'),
                DB::raw('COUNT(*) as transaksi')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        $chartLabels = [];
        $chartOmset = [];
        $chartModal = [];
        $chartProfit = [];
        for ($i = 11; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $key = $m->format('Y-m');
            $chartLabels[] = $m->translatedFormat('M Y');
            $row = $monthly->get($key);
            $chartOmset[] = (float) ($row->omset ?? 0);
            $chartModal[] = (float) ($row->modal ?? 0);
            $chartProfit[] = (float) ($row->profit ?? 0);
        }

        // Omset 7 hari terakhir untuk sparkline
        $daily = Transaction::where('status', 'completed')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->select(DB::raw("date(created_at) as hari"), DB::raw('SUM(total) as omset'), DB::raw('COUNT(*) as jml'))
            ->groupBy('hari')
            ->orderBy('hari')
            ->get()
            ->keyBy('hari');
        $dailyLabels = [];
        $dailyOmset = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $dailyLabels[] = $d->translatedFormat('d M');
            $dailyOmset[] = (float) ($daily->get($d->toDateString())->omset ?? 0);
        }

        // Produk terlaris bulan ini
        $topProducts = TransactionItem::select('product_id', 'product_name',
                DB::raw('SUM(qty) as qty'), DB::raw('SUM(subtotal) as pendapatan'))
            ->whereHas('transaction', fn($q) => $q->where('status', 'completed')
                ->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // Metode pembayaran bulan ini
        $paymentMethods = Transaction::where('status', 'completed')
            ->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)
            ->select('payment_method', DB::raw('COUNT(*) as jml'))
            ->groupBy('payment_method')
            ->pluck('jml', 'payment_method');

        // Transaksi terbaru
        $recentTransactions = Transaction::with('user')->latest()->limit(8)->get();

        // Stok menipis
        $lowStock = Product::where('is_active', true)->where('stock', '<=', 5)->orderBy('stock')->limit(6)->get();

        return view('dashboard', compact(
            'todayOmset', 'todayProfit', 'todayCount', 'monthOmset',
            'chartLabels', 'chartOmset', 'chartModal', 'chartProfit',
            'dailyLabels', 'dailyOmset', 'topProducts', 'paymentMethods',
            'recentTransactions', 'lowStock'
        ));
    }
}
