@extends('layouts.app')

@section('title', 'Kasir (POS)')
@section('subtitle', 'Buat transaksi penjualan baru')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 h-[calc(100vh-140px)]">
    <div class="xl:col-span-2 flex flex-col bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 space-y-3">
            <div class="relative">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="searchInput" placeholder="Cari produk atau scan SKU..." autofocus
                       class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
            </div>
            <div class="flex gap-2 overflow-x-auto scrollbar-thin pb-1">
                <button data-cat="all" class="cat-btn px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap bg-indigo-600 text-white">Semua</button>
                @foreach($categories as $cat)
                    <button data-cat="{{ $cat->id }}" class="cat-btn px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap bg-slate-100 text-slate-600 hover:bg-slate-200">{{ $cat->name }}</button>
                @endforeach
            </div>
        </div>
        <div class="flex-1 overflow-y-auto scrollbar-thin p-4">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3" id="productGrid">
                @foreach($products as $product)
                    <button class="product-card text-left p-3 rounded-xl border border-slate-200 hover:border-indigo-400 hover:shadow-md transition group {{ $product->stock <= 0 ? 'opacity-50 pointer-events-none' : '' }}"
                            data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                            data-stock="{{ $product->stock }}" data-cat="{{ $product->category_id }}" data-sku="{{ $product->sku }}">
                        <div class="aspect-square rounded-lg bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mb-2 text-2xl font-bold text-slate-400 group-hover:from-indigo-100 group-hover:to-violet-100 group-hover:text-indigo-500 transition">
                            {{ strtoupper(substr($product->name, 0, 1)) }}
                        </div>
                        <div class="text-xs font-semibold text-slate-800 truncate">{{ $product->name }}</div>
                        <div class="text-[10px] text-slate-400">{{ $product->sku }} · stok {{ $product->stock }}</div>
                        <div class="text-xs font-bold text-indigo-600 mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    </button>
                @endforeach
            </div>
            <div id="emptyState" class="hidden text-center py-12 text-slate-400 text-sm">Produk tidak ditemukan.</div>
        </div>
    </div>

    <div class="flex flex-col bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Keranjang</h2>
            <span class="text-xs font-semibold bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-full" id="cartCount">0 item</span>
        </div>
        <div class="flex-1 overflow-y-auto scrollbar-thin p-4 space-y-2" id="cartItems">
            <div class="h-full flex flex-col items-center justify-center text-slate-400 text-sm" id="cartEmpty">
                <svg class="w-12 h-12 mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 5.2c-.2.4.1.9.6.9H19M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/></svg>
                Klik produk untuk menambahkan
            </div>
        </div>
        <div class="border-t border-slate-200 p-4 space-y-3 bg-slate-50">
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Subtotal</span>
                <span class="font-semibold" id="subtotalText">Rp 0</span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="text-sm text-slate-500">Diskon (Rp)</span>
                <input type="number" id="discountInput" min="0" value="0"
                       class="w-28 text-right px-2 py-1.5 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex justify-between text-lg font-bold border-t border-slate-200 pt-2">
                <span>Total</span>
                <span class="text-indigo-600" id="totalText">Rp 0</span>
            </div>
            <input type="text" id="customerInput" placeholder="Nama pelanggan (opsional)"
                   class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <div class="grid grid-cols-4 gap-1.5">
                <button data-method="cash" class="method-btn px-2 py-2 rounded-lg text-xs font-semibold bg-indigo-600 text-white">Cash</button>
                <button data-method="qris" class="method-btn px-2 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600">QRIS</button>
                <button data-method="transfer" class="method-btn px-2 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600">Transfer</button>
                <button data-method="debit" class="method-btn px-2 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600">Debit</button>
            </div>
            <div class="relative">
                <span class="absolute left-3 top-2.5 text-sm text-slate-400 font-medium">Rp</span>
                <input type="number" id="paidInput" placeholder="0" min="0"
                       class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-right text-lg font-bold focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Kembalian</span>
                <span class="font-bold text-emerald-600" id="changeText">Rp 0</span>
            </div>
            <button id="checkoutBtn" disabled
                    class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold py-3.5 rounded-xl transition">
                Bayar Sekarang
            </button>
        </div>
    </div>
</div>

<div id="successModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h3 class="text-xl font-bold text-slate-900">Transaksi Berhasil!</h3>
        <p class="text-sm text-slate-500 mt-1" id="successCode"></p>
        <p class="text-lg font-bold text-emerald-600 mt-2" id="successChange"></p>
        <div class="flex gap-3 mt-6">
            <button onclick="closeModal()" class="flex-1 px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50">Tutup</button>
            <a id="receiptLink" href="#" target="_blank" class="flex-1 px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-semibold hover:bg-indigo-700">Cetak Struk</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pos.js') }}"></script>
@endpush
