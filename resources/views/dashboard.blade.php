@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan kinerja toko — ' . now()->translatedFormat('l, d F Y'))

@section('header-actions')
    <a href="{{ route('pos.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Transaksi Baru
    </a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Omset Hari Ini</span>
                <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900">Rp {{ number_format($todayOmset, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $todayCount }} transaksi hari ini</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Laba Hari Ini</span>
                <div class="w-9 h-9 rounded-lg bg-indigo-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-indigo-600">Rp {{ number_format($todayProfit, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-500 mt-1">Margin {{ $todayOmset > 0 ? number_format($todayProfit / $todayOmset * 100, 1) : 0 }}%</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Omset Bulan Ini</span>
                <div class="w-9 h-9 rounded-lg bg-violet-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-slate-900">Rp {{ number_format($monthOmset, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ now()->translatedFormat('F Y') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Stok Menipis</span>
                <div class="w-9 h-9 rounded-lg bg-amber-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="text-2xl font-bold text-amber-600">{{ $lowStock->count() }}</div>
            <div class="text-xs text-slate-500 mt-1">produk perlu restock</div>
        </div>
    </div>

    <!-- Grafik Bulanan -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="font-bold text-slate-900">Visualisasi Keuangan 12 Bulan</h2>
                <p class="text-xs text-slate-500">Perbandingan omset, modal, dan laba per bulan</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-medium">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-indigo-500"></span> Omset</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-rose-400"></span> Modal</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500"></span> Laba</span>
            </div>
        </div>
        <div class="h-80"><canvas id="monthlyChart"></canvas></div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm xl:col-span-2">
            <h2 class="font-bold text-slate-900 mb-1">Omset 7 Hari Terakhir</h2>
            <p class="text-xs text-slate-500 mb-5">Tren penjualan harian</p>
            <div class="h-64"><canvas id="dailyChart"></canvas></div>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-1">Metode Pembayaran</h2>
            <p class="text-xs text-slate-500 mb-5">Bulan ini</p>
            <div class="h-64 flex items-center justify-center"><canvas id="paymentChart"></canvas></div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-1">Produk Terlaris</h2>
            <p class="text-xs text-slate-500 mb-5">Bulan {{ now()->translatedFormat('F') }}</p>
            <div class="space-y-3">
                @forelse($topProducts as $i => $p)
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold
                            {{ $i === 0 ? 'bg-amber-100 text-amber-700' : ($i === 1 ? 'bg-slate-200 text-slate-600' : ($i === 2 ? 'bg-orange-100 text-orange-700' : 'bg-slate-100 text-slate-500')) }}">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-slate-800 truncate">{{ $p->product_name }}</div>
                            <div class="text-xs text-slate-500">Rp {{ number_format($p->pendapatan, 0, ',', '.') }}</div>
                        </div>
                        <span class="text-sm font-bold text-slate-700">{{ $p->qty }} pcs</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 text-center py-6">Belum ada penjualan bulan ini.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-bold text-slate-900">Transaksi Terbaru</h2>
                    <p class="text-xs text-slate-500">8 transaksi terakhir</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentTransactions as $trx)
                    <a href="{{ route('transactions.show', $trx) }}" class="flex items-center justify-between py-3 hover:bg-slate-50 -mx-2 px-2 rounded-lg transition">
                        <div>
                            <div class="text-sm font-medium text-slate-800">{{ $trx->code }}</div>
                            <div class="text-xs text-slate-500">{{ $trx->created_at->diffForHumans() }} · {{ $trx->user->name }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold text-slate-900">Rp {{ number_format($trx->total, 0, ',', '.') }}</div>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $trx->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $trx->status === 'completed' ? 'Selesai' : 'Refund' }}
                            </span>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-slate-400 text-center py-6">Belum ada transaksi.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if($lowStock->count() > 0)
    <div class="bg-amber-50 rounded-2xl p-6 border border-amber-200">
        <h2 class="font-bold text-amber-900 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Peringatan Stok Menipis
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($lowStock as $p)
                <div class="bg-white rounded-xl p-3 border border-amber-200">
                    <div class="text-sm font-medium text-slate-800 truncate">{{ $p->name }}</div>
                    <div class="flex items-center justify-between mt-1">
                        <span class="text-xs text-slate-500">{{ $p->sku }}</span>
                        <span class="text-xs font-bold {{ $p->stock == 0 ? 'text-red-600' : 'text-amber-600' }}">
                            {{ $p->stock == 0 ? 'Habis' : $p->stock . ' ' . $p->unit }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
    const rupiah = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);

    new Chart(document.getElementById('monthlyChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                { label: 'Omset', data: @json($chartOmset), backgroundColor: '#6366f1', borderRadius: 6, barPercentage: 0.7 },
                { label: 'Modal', data: @json($chartModal), backgroundColor: '#fb7185', borderRadius: 6, barPercentage: 0.7 },
                { label: 'Laba', data: @json($chartProfit), backgroundColor: '#10b981', borderRadius: 6, barPercentage: 0.7 },
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + rupiah(c.parsed.y) } },
                legend: { display: false }
            },
            scales: {
                y: { ticks: { callback: (v) => 'Rp' + (v / 1000000).toFixed(1) + 'jt' }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: @json($dailyLabels),
            datasets: [{
                label: 'Omset', data: @json($dailyOmset),
                borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.1)',
                fill: true, tension: 0.4, pointRadius: 4, pointBackgroundColor: '#6366f1'
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                tooltip: { callbacks: { label: (c) => 'Omset: ' + rupiah(c.parsed.y) } },
                legend: { display: false }
            },
            scales: {
                y: { ticks: { callback: (v) => 'Rp' + (v / 1000) + 'k' }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('paymentChart'), {
        type: 'doughnut',
        data: {
            labels: @json($paymentMethods->keys()->map(fn($m) => ucfirst($m))),
            datasets: [{
                data: @json($paymentMethods->values()),
                backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#8b5cf6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } } }
        }
    });
</script>
@endpush

