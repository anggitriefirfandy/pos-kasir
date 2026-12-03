<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user', 'items');

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $transactions = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product', 'user');
        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('items', 'user');
        return view('transactions.receipt', compact('transaction'));
    }

    public function refund(Transaction $transaction)
    {
        if ($transaction->status === 'refunded') {
            return back()->with('error', 'Transaksi sudah direfund.');
        }

        foreach ($transaction->items as $item) {
            $item->product->increment('stock', $item->qty);
        }

        $transaction->update(['status' => 'refunded']);
        return back()->with('success', 'Transaksi berhasil direfund, stok dikembalikan.');
    }
}
