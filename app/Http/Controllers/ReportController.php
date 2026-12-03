<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $base = Transaction::where('status', 'completed')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $totalOmset = (clone $base)->sum('total');
        $totalModal = (clone $base)->sum('total_cost');
        $totalProfit = (clone $base)->sum('profit');
        $totalCount = (clone $base)->count();
        $avgPerTrx = $totalCount > 0 ? $totalOmset / $totalCount : 0;

        // Harian untuk grafik
        $daily = (clone $base)->select(
                DB::raw("date(created_at) as hari"),
                DB::raw('SUM(total) as omset'),
                DB::raw('SUM(total_cost) as modal'),
                DB::raw('SUM(profit) as profit'),
                DB::raw('COUNT(*) as jml')
            )
            ->groupBy('hari')->orderBy('hari')->get();

        // Produk terlaris
        $topProducts = TransactionItem::select('product_name',
                DB::raw('SUM(qty) as qty'), DB::raw('SUM(subtotal) as pendapatan'),
                DB::raw('SUM((price - cost) * qty) as profit'))
            ->whereHas('transaction', fn($q) => $q->where('status', 'completed')
                ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('qty')->limit(10)->get();

        // Per kategori
        $perCategory = TransactionItem::select('categories.name',
                DB::raw('SUM(transaction_items.subtotal) as pendapatan'),
                DB::raw('SUM(transaction_items.qty) as qty'))
            ->join('products', 'products.id', '=', 'transaction_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereHas('transaction', fn($q) => $q->where('status', 'completed')
                ->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to))
            ->groupBy('categories.name')->orderByDesc('pendapatan')->get();

        // Metode pembayaran
        $perMethod = (clone $base)->select('payment_method', DB::raw('COUNT(*) as jml'), DB::raw('SUM(total) as nilai'))
            ->groupBy('payment_method')->get();

        // Kinerja kasir
        $perCashier = Transaction::where('status', 'completed')
            ->whereDate('transactions.created_at', '>=', $from)
            ->whereDate('transactions.created_at', '<=', $to)
            ->select('users.name', DB::raw('COUNT(*) as jml'), DB::raw('SUM(total) as nilai'))
            ->join('users', 'users.id', '=', 'transactions.user_id')
            ->groupBy('users.name')->orderByDesc('nilai')->get();

        return view('reports.index', compact(
            'from', 'to', 'totalOmset', 'totalModal', 'totalProfit',
            'totalCount', 'avgPerTrx', 'daily', 'topProducts',
            'perCategory', 'perMethod', 'perCashier'
        ));
    }
}
