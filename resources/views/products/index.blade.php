@extends('layouts.app')

@section('title', 'Produk')
@section('subtitle', 'Kelola daftar produk dan stok')

@section('header-actions')
    <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <form method="GET" class="p-4 border-b border-slate-200 flex flex-wrap gap-3 items-center">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk / SKU..."
               class="flex-1 min-w-[200px] px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <select name="category" class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">Filter</button>
        <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase">
                    <th class="px-5 py-3">Produk</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3 text-right">Harga Jual</th>
                    <th class="px-5 py-3 text-right">Modal</th>
                    <th class="px-5 py-3 text-right">Margin</th>
                    <th class="px-5 py-3 text-center">Stok</th>
                    <th class="px-5 py-3 text-center">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <div class="font-semibold text-slate-800">{{ $product->name }}</div>
                            <div class="text-xs text-slate-400">{{ $product->sku }}</div>
                        </td>
                        <td class="px-5 py-3">{{ $product->category->name }}</td>
                        <td class="px-5 py-3 text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right text-slate-500">Rp {{ number_format($product->cost, 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right text-emerald-600 font-semibold">
                            {{ $product->price > 0 ? number_format(($product->price - $product->cost) / $product->price * 100, 0) : 0 }}%
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $product->stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $product->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $product->is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right space-x-2">
                            <a href="{{ route('products.edit', $product) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold text-red-500 hover:text-red-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-5 py-10 text-center text-slate-400">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-5 py-4 border-t border-slate-200">
        {{ $products->links() }}
    </div>
</div>
@endsection
