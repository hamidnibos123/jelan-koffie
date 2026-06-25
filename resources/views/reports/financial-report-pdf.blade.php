<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Keuangan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #292524;
        }

        .header {
            padding-bottom: 14px;
            border-bottom: 3px solid #6f4e37;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #4a2d20;
        }

        .header p {
            margin: 5px 0 0;
            color: #78716c;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin: 0 -8px 18px;
        }

        .summary td {
            width: 25%;
            padding: 12px;
            border: 1px solid #e7d9cc;
            border-radius: 8px;
            background: #faf7f3;
        }

        .summary-label {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            color: #78716c;
        }

        .summary-value {
            margin-top: 6px;
            font-size: 15px;
            font-weight: bold;
            color: #292524;
        }

        h2 {
            margin: 20px 0 8px;
            font-size: 14px;
            color: #4a2d20;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            padding: 7px;
            border: 1px solid #d6d3d1;
            background: #6f4e37;
            color: white;
            text-align: left;
            font-size: 8px;
        }

        table.data td {
            padding: 6px 7px;
            border: 1px solid #e7e5e4;
            vertical-align: top;
        }

        table.data tr:nth-child(even) {
            background: #fafaf9;
        }

        .text-right {
            text-align: right;
        }

        .note {
            margin-top: 18px;
            padding: 10px;
            border: 1px solid #fde68a;
            background: #fffbeb;
            color: #92400e;
        }

        .footer {
            margin-top: 18px;
            padding-top: 10px;
            border-top: 1px solid #d6d3d1;
            color: #78716c;
            font-size: 8px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Keuangan Jelang Koffie</h1>

        <p>
            Periode
            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            sampai
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </p>

        <p>
            Metode pembayaran:
            {{ $paymentMethodLabel }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">
                    Total Pendapatan
                </div>

                <div class="summary-value">
                    Rp {{ number_format(
                        $summary['total_revenue'],
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Pendapatan Tunai
                </div>

                <div class="summary-value">
                    Rp {{ number_format(
                        $summary['cash_revenue'],
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Total Pembelian
                </div>

                <div class="summary-value">
                    Rp {{ number_format(
                        $summary['total_purchases'],
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Pembelian Tunai
                </div>

                <div class="summary-value">
                    Rp {{ number_format(
                        $summary['cash_purchases'],
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>
        </tr>

        <tr>
            <td>
                <div class="summary-label">
                    Selisih Pendapatan & Pembelian
                </div>

                <div class="summary-value">
                    Rp {{ number_format(
                        $summary[
                            'revenue_purchase_difference'
                        ],
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Arus Kas Tunai
                </div>

                <div class="summary-value">
                    Rp {{ number_format(
                        $summary['net_cash_flow'],
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Transaksi
                </div>

                <div class="summary-value">
                    {{ number_format(
                        $summary['total_transactions']
                    ) }}
                </div>
            </td>

            <td>
                <div class="summary-label">
                    Catatan Pembelian
                </div>

                <div class="summary-value">
                    {{ number_format(
                        $summary[
                            'total_purchase_records'
                        ]
                    ) }}
                </div>
            </td>
        </tr>
    </table>

    <h2>Rincian Penjualan</h2>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Menu</th>
                <th>Kategori</th>
                <th>Qty</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $sale
                            ->transaction_date
                            ->timezone('Asia/Makassar')
                            ->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $sale->menu?->name
                            ?? 'Menu tidak tersedia' }}
                    </td>

                    <td>
                        {{ $sale->menu?->category
                            ?? '-' }}
                    </td>

                    <td>
                        {{ number_format(
                            $sale->quantity
                        ) }}
                    </td>

                    <td>
                        {{ ucfirst(
                            str_replace(
                                '-',
                                ' ',
                                $sale->payment_method
                            )
                        ) }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format(
                            $sale->total_price,
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Tidak ada transaksi penjualan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rincian Pembelian</h2>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Barang</th>
                <th>Supplier</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($purchases as $purchase)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $purchase
                            ->purchase_date
                            ->timezone('Asia/Makassar')
                            ->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $purchase->item_name }}
                    </td>

                    <td>
                        {{ $purchase->supplier_name }}
                    </td>

                    <td>
                        {{ rtrim(
                            rtrim(
                                number_format(
                                    $purchase->quantity,
                                    2,
                                    ',',
                                    '.'
                                ),
                                '0'
                            ),
                            ','
                        ) }}

                        {{ $purchase->unit }}
                    </td>

                    <td>
                        {{ ucfirst(
                            str_replace(
                                '-',
                                ' ',
                                $purchase->payment_method
                            )
                        ) }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format(
                            $purchase->total_price,
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        Tidak ada data pembelian.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="note">
        Selisih pendapatan dan pembelian bukan laba bersih
        karena belum memperhitungkan stok tersisa, gaji,
        listrik, sewa, pajak, dan biaya operasional lain.
    </div>

    <div class="footer">
        Dicetak pada
        {{ now('Asia/Makassar')->format('d/m/Y H:i') }}
        WITA.
    </div>
</body>
</html>