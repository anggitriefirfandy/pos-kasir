<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk — {{ $transaction->code }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 12px; max-width: 300px; margin: 0 auto; padding: 16px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        @media print { button { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="center bold">{{ \App\Models\Setting::get('store_name', 'POS Kasir') }}</div>
    <div class="center">{{ \App\Models\Setting::get('store_address') }}</div>
    <div class="center">{{ \App\Models\Setting::get('store_phone') }}</div>
    <div class="line"></div>
    <table>
        <tr><td>No</td><td class="right">{{ $transaction->code }}</td></tr>
        <tr><td>Tanggal</td><td class="right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Kasir</td><td class="right">{{ $transaction->user->name }}</td></tr>
        @if($transaction->customer_name)
            <tr><td>Pelanggan</td><td class="right">{{ $transaction->customer_name }}</td></tr>
        @endif
    </table>
    <div class="line"></div>
    <table>
        @foreach($transaction->items as $item)
            <tr>
                <td colspan="2">{{ $item->product_name }}</td>
            </tr>
            <tr>
                <td>{{ $item->qty }} x {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
    <div class="line"></div>
    <table>
        <tr><td>Subtotal</td><td class="right">{{ number_format($transaction->subtotal, 0, ',', '.') }}</td></tr>
        @if($transaction->discount > 0)
            <tr><td>Diskon</td><td class="right">-{{ number_format($transaction->discount, 0, ',', '.') }}</td></tr>
        @endif
        <tr class="bold"><td>TOTAL</td><td class="right">{{ number_format($transaction->total, 0, ',', '.') }}</td></tr>
        <tr><td>Bayar ({{ strtoupper($transaction->payment_method) }})</td><td class="right">{{ number_format($transaction->paid, 0, ',', '.') }}</td></tr>
        <tr><td>Kembali</td><td class="right">{{ number_format($transaction->change, 0, ',', '.') }}</td></tr>
    </table>
    <div class="line"></div>
    <div class="center">{{ \App\Models\Setting::get('receipt_footer', 'Terima kasih!') }}</div>
    <button onclick="window.print()" style="margin-top:16px;width:100%;padding:8px;">Cetak</button>
</body>
</html>
