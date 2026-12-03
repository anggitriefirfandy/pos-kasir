@extends('layouts.app')

@section('title', 'Histori Transaksi')
@section('subtitle', 'Semua riwayat transaksi penjualan')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Filter -->
    <form method="GET" class="p-4 border-b border-slate-200 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="text-xs font-semibold text-slate-500 block mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="No. struk / pelanggan..."
                   class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-500 block mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-500 block mb-1">Sampai</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-500 block mb-1">Status</label>
            <select name="status" class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refund</option>
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-500 block mb-1">Pembayaran</label>
            <select name="method" class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">Semua</option>
                <option value="cash" {{ request('method') === 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="qris" {{ request('method') === 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="transfer" {{ request('method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                <option value="debit" {{ request('method') === 'debit' ? 'selected' : '' }}>Debit</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">Filter</button>
        <a href="{{ route('transactions.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
    </form>

    <!-- Tabel -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">
                    <th class="px-5 py-3">No. Struk</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Kasir</th>
                    <th class="px-5 py-3">Item</th>
                    <th class="px-5 py-3">Pembayaran</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $trx)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-semibold text-indigo-600">
                            <a href="{{ route('transactions.show', $trx) }}">{{ $trx->code }}</a>
                        </td>
                        <td class="px-5 py-3 text-slate-600">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3">{{ $trx->user->name }}</td>
                        <td class="px-5 py-3">{{ $trx->items->count() }} produk</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-1 rounded-md bg-slate-100 text-xs font-semibold">{{ strtoupper($trx->payment_method) }}</span>
                        </td>
                        <td class="px-5 py-3 text-right font-bold">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $trx->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $trx->status === 'completed' ? 'SELESAI' : 'REFUND' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('transactions.receipt', $trx) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">Struk</a>
                            <a href="{{ route('transactions.show', $trx) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-5 py-10 text-center text-slate-400">Tidak ada transaksi ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-5 py-4 border-t border-slate-200">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
