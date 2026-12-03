@extends('layouts.app')

@section('title', 'Laporan')
@section('subtitle', 'Analisis penjualan dan keuangan')

@section('content')
<div class="space-y-6">
    <form method="GET" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="text-xs font-semibold text-slate-500 block mb-1">Dari Tanggal</label>
            <input type="date" name="from" value="{{ $from }}" class="px-3 py-2 border border-slate-200 rounded-lg text-sm">
        </div>
        <div>
            <label class="text-xs font-semibold text-slate-500 block mb-1">Sampai</label>
            <input type="date" name="to" value="{{ $to }}" class="px-3 py-2 border border-slate-200 rounded-lg text-sm">
        </div>
        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700">Terapkan</button>
        <div class="flex gap-1">
            <a href="{{ route('reports.index', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString()]) }}" class="px-3 py-2 text-xs font-semibold border border-slate-200 rounded-lg hover:bg-slate-50">Bulan Ini</a>
            <a href="{{ route('reports.index', ['from' => now()->subMonth()->startOfMonth()->toDateString(), 'to' => now()->subMonth()->endOfMonth()->toDateString()]) }}" class="px-3 py-2 text-xs font-semibold border border-slate-200 rounded-lg hover:bg-slate-50">Bulan Lalu</a>
            <a href="{{ route('reports.index', ['from' => now()->startOfYear()->toDateString(), 'to' => now()->toDateString()]) }}" class="px-3 py-2 text-xs font-semibold border border-slate-200 rounded-lg hover:bg-slate-50">Tahun Ini</a>
        </div>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Total Omset</div>
            <div class="text-xl font-bold text-indigo-600">Rp {{ number_format($totalOmset, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Total Modal</div>
            <div class="text-xl font-bold text-rose-500">Rp {{ number_format($totalModal, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Laba Kotor</div>
            <div class="text-xl font-bold text-emerald-600">Rp {{ number_format($totalProfit, 0, ',', '.') }}</div>
            <div class="text-xs text-slate-500 mt-1">Margin {{ $totalOmset > 0 ? number_format($totalProfit / $totalOmset * 100, 1) : 0 }}%</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Transaksi</div>
            <div class="text-xl font-bold text-slate-900">{{ number_format($totalCount) }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Rata-rata/Transaksi</div>
            <div class="text-xl font-bold text-slate-900">Rp {{ number_format($avgPerTrx, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-1">Tren Harian ({{ $from }} — {{ $to }})</h2>
        <p class="text-xs text-slate-500 mb-5">Omset, modal, dan laba per hari</p>
        <div class="h-80"><canvas id="reportChart"></canvas></div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4">Produk Terlaris</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase">
                    <th class="py-2">Produk</th><th class="py-2 text-right">Qty</th><th class="py-2 text-right">Pendapatan</th><th class="py-2 text-right">Laba</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($topProducts as $p)
                        <tr>
                            <td class="py-2 font-medium">{{ $p->product_name }}</td>
                            <td class="py-2 text-right">{{ $p->qty }}</td>
                            <td class="py-2 text-right">Rp {{ number_format($p->pendapatan, 0, ',', '.') }}</td>
                            <td class="py-2 text-right text-emerald-600">Rp {{ number_format($p->profit, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4">Penjualan per Kategori</h2>
            <div class="space-y-3">
                @forelse($perCategory as $cat)
                    @php $max = $perCategory->max('pendapatan') ?: 1; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium">{{ $cat->name }}</span>
                            <span class="font-semibold">Rp {{ number_format($cat->pendapatan, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $cat->pendapatan / $max * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 text-center py-6">Tidak ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4">Metode Pembayaran</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase">
                    <th class="py-2">Metode</th><th class="py-2 text-right">Transaksi</th><th class="py-2 text-right">Nilai</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($perMethod as $m)
                        <tr>
                            <td class="py-2 font-medium">{{ strtoupper($m->payment_method) }}</td>
                            <td class="py-2 text-right">{{ $m->jml }}</td>
                            <td class="py-2 text-right font-semibold">Rp {{ number_format($m->nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <h2 class="font-bold text-slate-900 mb-4">Kinerja Kasir</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs font-semibold text-slate-500 uppercase">
                    <th class="py-2">Kasir</th><th class="py-2 text-right">Transaksi</th><th class="py-2 text-right">Omset</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($perCashier as $c)
                        <tr>
                            <td class="py-2 font-medium">{{ $c->name }}</td>
                            <td class="py-2 text-right">{{ $c->jml }}</td>
                            <td class="py-2 text-right font-semibold">Rp {{ number_format($c->nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rupiah = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);
    new Chart(document.getElementById('reportChart'), {
        type: 'line',
        data: {
            labels: @json($daily->pluck('hari')),
            datasets: [
                { label: 'Omset', data: @json($daily->pluck('omset')), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.08)', fill: true, tension: 0.3 },
                { label: 'Modal', data: @json($daily->pluck('modal')), borderColor: '#fb7185', backgroundColor: 'transparent', tension: 0.3 },
                { label: 'Laba', data: @json($daily->pluck('profit')), borderColor: '#10b981', backgroundColor: 'transparent', tension: 0.3 },
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { tooltip: { callbacks: { label: (c) => c.dataset.label + ': ' + rupiah(c.parsed.y) } } },
            scales: {
                y: { ticks: { callback: (v) => 'Rp' + (v / 1000) + 'k' }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush

