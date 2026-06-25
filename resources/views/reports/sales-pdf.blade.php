<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Jelang Koffie</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #352820; margin: 24px; }
        .header { padding-bottom: 16px; margin-bottom: 18px; border-bottom: 2px solid #8f5c3f; }
        .brand { font-size: 22px; font-weight: bold; color: #6f4e37; }
        .title { margin-top: 4px; font-size: 14px; font-weight: bold; }
        .meta { margin-top: 5px; color: #75685e; line-height: 1.5; }
        .summary { width: 100%; margin-bottom: 18px; border-collapse: separate; border-spacing: 6px 0; }
        .summary td { width: 33.333%; padding: 12px; background: #f7f1ea; border: 1px solid #eadfd3; }
        .summary-label { color: #7b6f65; font-size: 9px; text-transform: uppercase; }
        .summary-value { margin-top: 5px; font-size: 15px; font-weight: bold; color: #2d211a; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { padding: 8px 6px; background: #6f4e37; color: #fff; text-align: left; font-size: 9px; }
        table.data td { padding: 7px 6px; border-bottom: 1px solid #e8dfd6; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #fcf9f5; }
        .right { text-align: right; }
        .footer { margin-top: 18px; padding-top: 10px; border-top: 1px solid #e8dfd6; text-align: center; color: #8c8075; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">JELANG KOFFIE</div>
        <div class="title">Laporan Penjualan</div>
        <div class="meta">
            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}–{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}<br>
            Kategori: {{ $category === 'all' ? 'Semua kategori' : $category }}<br>
            Dicetak: {{ now()->timezone('Asia/Makassar')->format('d M Y, H:i') }} WITA
        </div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ number_format($totalTransactions) }}</div>
            </td>
            <td>
                <div class="summary-label">Total Item Terjual</div>
                <div class="summary-value">{{ number_format($totalItems) }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th class="right">Qty</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sales as $sale)
                @php
                    $unitPrice = (float) ($sale->unit_price
                        ?? ((float) $sale->total_price / max(1, (int) $sale->quantity)));
                @endphp
                <tr>
                    <td>{{ $sale->transaction_date->timezone('Asia/Makassar')->format('d/m/Y H:i') }}</td>
                    <td>{{ $sale->menu?->name ?? 'Menu tidak tersedia' }}</td>
                    <td>{{ $sale->menu?->category ?? '-' }}</td>
                    <td class="right">{{ $sale->quantity }}</td>
                    <td class="right">Rp {{ number_format($unitPrice, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan dibuat otomatis oleh Jelang Koffie Dashboard.
    </div>
</body>
</html>
