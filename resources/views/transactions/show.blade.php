@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('subtitle', $transaction->code)

@section('header-actions')
    <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
       class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">Cetak Struk</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Item Transaksi</h2>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $transaction->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                {{ $transaction->status === 'completed' ? 'SELESAI' : 'REFUND' }}
            </span>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase">
                    <th class="px-6 py-3">Produk</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-center">Qty</th>
                    <th class="px-6 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($transaction->items as $item)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $item->product_name }}</td>
                        <td class="px-6 py-3 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 text-center">{{ $item->qty }}</td>
                        <td class="px-6 py-3 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-3">
            <h3 class="font-bold text-slate-900 mb-2">Ringkasan Pembayaran</h3>
            <div class="flex justify-between text-sm"><span class="text-slate-500">Subtotal</span><span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-slate-500">Diskon</span><span class="text-red-500">-Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-lg font-bold border-t pt-2"><span>Total</span><span class="text-indigo-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-slate-500">Bayar ({{ strtoupper($transaction->payment_method) }})</span><span>Rp {{ number_format($transaction->paid, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-slate-500">Kembalian</span><span class="text-emerald-600 font-semibold">Rp {{ number_format($transaction->change, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-sm border-t pt-2"><span class="text-slate-500">Laba Kotor</span><span class="font-bold text-emerald-600">Rp {{ number_format($transaction->profit, 0, ',', '.') }}</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-2 text-sm">
            <h3 class="font-bold text-slate-900 mb-2">Informasi</h3>
            <div class="flex justify-between"><span class="text-slate-500">Kasir</span><span class="font-medium">{{ $transaction->user->name }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Waktu</span><span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span></div>
            @if($transaction->customer_name)
                <div class="flex justify-between"><span class="text-slate-500">Pelanggan</span><span>{{ $transaction->customer_name }}</span></div>
            @endif
        </div>

        @if($transaction->status === 'completed' && auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('transactions.refund', $transaction) }}" onsubmit="return confirm('Yakin refund transaksi ini? Stok akan dikembalikan.')">
                @csrf
                <button class="w-full px-4 py-2.5 border border-red-200 text-red-600 rounded-xl text-sm font-semibold hover:bg-red-50">Refund Transaksi</button>
            </form>
        @endif
    </div>
</div>
@endsection
