<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>
        Laporan Harian Operasional #{{ $closing->operating_day }}
    </title>

    <style>
        @page {
            margin: 25px 28px 45px 28px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #2d3748;
        }

        .header {
            width: 100%;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 3px solid #f59e0b;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo-cell {
            width: 65px;
        }

        .logo {
            width: 52px;
            height: 52px;
        }

        .brand {
            color: #f59e0b;
            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .report-title {
            margin-top: 3px;
            color: #1f2937;
            font-size: 14px;
            font-weight: bold;
        }

        .report-date {
            margin-top: 3px;
            color: #6b7280;
            font-size: 9px;
        }

        .operating-badge {
            display: inline-block;
            padding: 5px 9px;
            border: 1px solid #f59e0b;
            border-radius: 4px;
            background-color: #fef3c7;
            color: #92400e;
            font-size: 9px;
            font-weight: bold;
        }

        .summary {
            width: 100%;
            margin-bottom: 17px;
            border-collapse: separate;
            border-spacing: 6px 0;
        }

        .summary td {
            width: 33.33%;
            padding: 12px 10px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #f5c453;
            background-color: #fffbeb;
        }

        .summary-label {
            margin-bottom: 4px;
            color: #6b7280;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .summary-value {
            color: #1f2937;
            font-size: 15px;
            font-weight: bold;
        }

        .info-box {
            margin-bottom: 18px;
            padding: 10px 12px;
            border-left: 4px solid #f59e0b;
            background-color: #f8fafc;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 4px;
            border: none;
            vertical-align: top;
        }

        .info-label {
            width: 110px;
            color: #4b5563;
            font-weight: bold;
        }

        .section-title {
            margin: 0 0 8px 0;
            color: #1f2937;
            font-size: 12px;
            font-weight: bold;
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
        }

        .transaction-table thead {
            display: table-header-group;
        }

        .transaction-table tr {
            page-break-inside: avoid;
        }

        .transaction-table th {
            padding: 7px 6px;
            border: 1px solid #d97706;
            background-color: #f59e0b;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-align: left;
        }

        .transaction-table td {
            padding: 6px;
            border: 1px solid #e5e7eb;
            font-size: 8.5px;
            vertical-align: top;
        }

        .transaction-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .nowrap {
            white-space: nowrap;
        }

        .total-row td {
            border-top: 2px solid #f59e0b;
            background-color: #fef3c7 !important;
            color: #1f2937;
            font-weight: bold;
        }

        .empty-row td {
            padding: 20px;
            text-align: center;
            color: #9ca3af;
            font-style: italic;
        }

        .notes {
            margin-top: 16px;
            padding: 10px 12px;
            border: 1px solid #fde68a;
            background-color: #fffbeb;
        }

        .notes-title {
            margin-bottom: 4px;
            color: #92400e;
            font-size: 9px;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            right: 0;
            bottom: -28px;
            left: 0;
            padding-top: 7px;
            border-top: 1px solid #e5e7eb;
            color: #9ca3af;
            font-size: 7.5px;
            text-align: center;
        }

        .page-number::after {
            content: counter(page);
        }
    </style>
</head>

<body>
    @php
        $closingDate = $closing->closing_date ? $closing->closing_date->copy()->timezone('Asia/Makassar') : null;

        $closingTime = $closing->created_at ? $closing->created_at->copy()->timezone('Asia/Makassar') : null;

        $totalQuantity = $sales->sum('quantity');
        $totalSales = $sales->sum('total_price');
    @endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    {{-- Logo harus berupa file lokal di folder public --}}
                    @if (file_exists(public_path('images/logo-jelang-koffie.png')))
                        <img src="{{ public_path('images/logo-jelang-koffie.png') }}" alt="Logo Jelang Koffie"
                            class="logo">
                    @endif
                </td>

                <td>
                    <div class="brand">JELANG KOFFIE</div>

                    <div class="report-title">
                        Laporan Penutupan Kas Harian
                    </div>

                    <div class="report-date">
                        @if ($closingDate)
                            {{ $closingDate->locale('id')->isoFormat('dddd, D MMMM Y') }}
                        @else
                            Tanggal tidak tersedia
                        @endif
                    </div>
                </td>

                <td class="text-right">
                    <span class="operating-badge">
                        Hari Operasional #{{ $closing->operating_day }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">
                    Total Pendapatan
                </div>

                <div class="summary-value">
                    Rp
                    {{ number_format((float) $closing->total_revenue, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Total Transaksi
                </div>

                <div class="summary-value">
                    {{ number_format((int) $closing->total_transactions, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Total Barang Terjual
                </div>

                <div class="summary-value">
                    {{ number_format((int) $closing->total_items, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">Ditutup oleh</td>
                <td>
                    : {{ $closing->closedBy?->name ?? 'Pengguna tidak tersedia' }}
                </td>
            </tr>

            <tr>
                <td class="info-label">Waktu penutupan</td>
                <td>
                    :
                    @if ($closingTime)
                        {{ $closingTime->format('H:i:s') }} WITA
                    @else
                        -
                    @endif
                </td>
            </tr>

            <tr>
                <td class="info-label">Jumlah data</td>
                <td>
                    : {{ number_format($sales->count(), 0, ',', '.') }}
                    transaksi
                </td>
            </tr>
        </table>
    </div>

    <h3 class="section-title">Rincian Transaksi</h3>

    <table class="transaction-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 28px;">
                    No
                </th>

                <th style="width: 48px;">
                    Waktu
                </th>

                <th>
                    Menu
                </th>

                <th style="width: 85px;">
                    Kategori
                </th>

                <th class="text-center" style="width: 38px;">
                    Qty
                </th>

                <th class="text-right" style="width: 85px;">
                    Harga Satuan
                </th>

                <th class="text-right" style="width: 90px;">
                    Total
                </th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sales as $index => $sale)
                <tr>
                    <td class="text-center">
                        {{ $index + 1 }}
                    </td>

                    <td class="nowrap">
                        {{ $sale->transaction_date ? $sale->transaction_date->copy()->timezone('Asia/Makassar')->format('H:i') : '-' }}
                    </td>

                    <td>
                        {{ $sale->menu?->name ?? 'Menu tidak tersedia' }}
                    </td>

                    <td>
                        {{ $sale->menu?->category ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ number_format((int) $sale->quantity, 0, ',', '.') }}
                    </td>

                    <td class="text-right nowrap">
                        Rp
                        {{ number_format((float) ($sale->unit_price ?? ((float) $sale->total_price / max(1, (int) $sale->quantity))), 0, ',', '.') }}
                    </td>

                    <td class="text-right nowrap">
                        Rp
                        {{ number_format((float) $sale->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr class="empty-row">
                    <td colspan="7">
                        Tidak ada transaksi pada periode penutupan ini.
                    </td>
                </tr>
            @endforelse

            <tr class="total-row">
                <td colspan="4" class="text-right">
                    TOTAL
                </td>

                <td class="text-center">
                    {{ number_format((int) $totalQuantity, 0, ',', '.') }}
                </td>

                <td></td>

                <td class="text-right nowrap">
                    Rp
                    {{ number_format((float) $totalSales, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    @if ($closing->notes)
        <div class="notes">
            <div class="notes-title">
                Catatan Penutupan
            </div>

            <div>
                {{ $closing->notes }}
            </div>
        </div>
    @endif

    <div class="footer">
        Dicetak pada
        {{ now()->timezone('Asia/Makassar')->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
        WITA
        &nbsp; | &nbsp;
        Café BI Dashboard
        &nbsp; | &nbsp;
        Halaman <span class="page-number"></span>
    </div>
</body>

</html>
