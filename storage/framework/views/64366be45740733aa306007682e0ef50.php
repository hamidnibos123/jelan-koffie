<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Penjualan Jelang Koffie</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 24px 27px 42px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;

            color: #352820;

            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            line-height: 1.4;
        }

        .header {
            margin-bottom: 16px;
            padding-bottom: 13px;

            border-bottom: 3px solid #6f4e37;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            padding: 0;

            border: none;

            vertical-align: middle;
        }

        .logo-cell {
            width: 60px;
        }

        .logo {
            width: 48px;
            height: 48px;

            object-fit: contain;
        }

        .brand {
            color: #6f4e37;

            font-size: 19px;
            font-weight: bold;
        }

        .title {
            margin-top: 2px;

            color: #292524;

            font-size: 13px;
            font-weight: bold;
        }

        .meta {
            margin-top: 4px;

            color: #75685e;

            font-size: 8px;
            line-height: 1.6;
        }

        .badge {
            display: inline-block;

            padding: 5px 8px;

            border: 1px solid #d8b99f;
            border-radius: 4px;

            color: #6f4e37;
            background: #faf2eb;

            font-size: 8px;
            font-weight: bold;
        }

        .summary {
            width: 100%;

            margin-bottom: 16px;

            border-collapse: separate;
            border-spacing: 6px 0;
        }

        .summary td {
            width: 25%;

            padding: 11px;

            border: 1px solid #eadfd3;

            background: #f7f1ea;
        }

        .summary-label {
            color: #7b6f65;

            font-size: 7px;
            font-weight: bold;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .summary-value {
            margin-top: 5px;

            color: #2d211a;

            font-size: 14px;
            font-weight: bold;
        }

        .data {
            width: 100%;

            border-collapse: collapse;
        }

        .data thead {
            display: table-header-group;
        }

        .data tr {
            page-break-inside: avoid;
        }

        .data th {
            padding: 7px 5px;

            border: 1px solid #5c3d2b;

            color: #ffffff;
            background: #6f4e37;

            font-size: 7.5px;
            font-weight: bold;
            text-align: left;
        }

        .data td {
            padding: 6px 5px;

            border: 1px solid #e8dfd6;

            font-size: 7.8px;
            vertical-align: top;
        }

        .data tbody tr:nth-child(even) {
            background: #fcf9f5;
        }

        .right {
            text-align: right !important;
        }

        .center {
            text-align: center !important;
        }

        .nowrap {
            white-space: nowrap;
        }

        .invoice {
            color: #6f4e37;

            font-family: DejaVu Sans Mono, monospace;
            font-size: 7px;
            font-weight: bold;
        }

        .total-row td {
            border-top: 2px solid #6f4e37;

            background: #f7f1ea !important;

            font-weight: bold;
        }

        .note {
            margin-top: 12px;
            padding: 8px 10px;

            border: 1px solid #bae6fd;

            color: #075985;
            background: #f0f9ff;

            font-size: 7.5px;
        }

        .footer {
            position: fixed;
            right: 0;
            bottom: -27px;
            left: 0;

            padding-top: 7px;

            border-top: 1px solid #e8dfd6;

            color: #8c8075;

            font-size: 7px;
            text-align: center;
        }

        .page-number::after {
            content: counter(page);
        }
    </style>
</head>

<body>
    <?php
        $paymentMethodLabel = function (
            ?string $method
        ): string {
            return match ($method) {
                'cash' => 'Tunai',
                'qris' => 'QRIS',
                'debit' => 'Kartu Debit',
                'credit' => 'Kartu Kredit',
                'e-wallet' => 'E-Wallet',
                'transfer' => 'Transfer Bank',
                default => ucfirst(
                    str_replace(
                        '-',
                        ' ',
                        $method ?? '-'
                    )
                ),
            };
        };
    ?>

    <div class="header">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                        file_exists(
                            public_path(
                                'images/logo.png'
                            )
                        )
                    ): ?>
                        <img
                            src="<?php echo e(public_path(
                                'images/logo.png'
                            )); ?>"
                            alt="Logo Jelang Koffie"
                            class="logo"
                        >
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>

                <td>
                    <div class="brand">
                        JELANG KOFFIE
                    </div>

                    <div class="title">
                        Laporan Penjualan
                    </div>

                    <div class="meta">
                        Periode:
                        <?php echo e(\Carbon\Carbon::parse(
                            $startDate
                        )->format('d/m/Y')); ?>

                        sampai
                        <?php echo e(\Carbon\Carbon::parse(
                            $endDate
                        )->format('d/m/Y')); ?>


                        <br>

                        Kategori:
                        <?php echo e($category === 'all'
                            ? 'Semua Kategori'
                            : $category); ?>


                        <br>

                        Dicetak:
                        <?php echo e(now()
                            ->timezone(
                                'Asia/Makassar'
                            )
                            ->format(
                                'd/m/Y H:i'
                            )); ?>

                        WITA
                    </div>
                </td>

                <td class="right">
                    <span class="badge">
                        Laporan Owner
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
                    Rp <?php echo e(number_format(
                        $totalRevenue,
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">
                    Total Nota Transaksi
                </div>

                <div class="summary-value">
                    <?php echo e(number_format(
                        $totalTransactions
                    )); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">
                    Total Item Terjual
                </div>

                <div class="summary-value">
                    <?php echo e(number_format(
                        $totalItems
                    )); ?>

                </div>
            </td>

            <td>
                <div class="summary-label">
                    Detail Menu
                </div>

                <div class="summary-value">
                    <?php echo e(number_format(
                        $totalDetailRows
                    )); ?>

                </div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th
                    class="center"
                    style="width: 26px;"
                >
                    No
                </th>

                <th style="width: 105px;">
                    Nomor Nota
                </th>

                <th style="width: 82px;">
                    Tanggal
                </th>

                <th>
                    Menu
                </th>

                <th style="width: 82px;">
                    Kategori
                </th>

                <th
                    class="center"
                    style="width: 38px;"
                >
                    Qty
                </th>

                <th
                    class="right"
                    style="width: 82px;"
                >
                    Harga Satuan
                </th>

                <th style="width: 74px;">
                    Pembayaran
                </th>

                <th
                    class="right"
                    style="width: 87px;"
                >
                    Subtotal
                </th>
            </tr>
        </thead>

        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $unitPrice = (float) (
                        $sale->unit_price
                        ?? (
                            (float) $sale->total_price
                            /
                            max(
                                1,
                                (int) $sale->quantity
                            )
                        )
                    );

                    $invoiceNumber =
                        $sale->transaction?->invoice_number
                        ?? 'LEGACY-'
                            . str_pad(
                                (string) $sale->id,
                                8,
                                '0',
                                STR_PAD_LEFT
                            );
                ?>

                <tr>
                    <td class="center">
                        <?php echo e($loop->iteration); ?>

                    </td>

                    <td class="invoice nowrap">
                        <?php echo e($invoiceNumber); ?>

                    </td>

                    <td class="nowrap">
                        <?php echo e($sale
                            ->transaction_date
                            ->timezone(
                                'Asia/Makassar'
                            )
                            ->format(
                                'd/m/Y H:i'
                            )); ?>

                    </td>

                    <td>
                        <?php echo e($sale->menu?->name
                            ?? 'Menu tidak tersedia'); ?>

                    </td>

                    <td>
                        <?php echo e($sale->menu?->category
                            ?? '-'); ?>

                    </td>

                    <td class="center">
                        <?php echo e(number_format(
                            $sale->quantity
                        )); ?>

                    </td>

                    <td class="right nowrap">
                        Rp <?php echo e(number_format(
                            $unitPrice,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </td>

                    <td>
                        <?php echo e($paymentMethodLabel(
                            $sale->payment_method
                        )); ?>

                    </td>

                    <td class="right nowrap">
                        Rp <?php echo e(number_format(
                            $sale->total_price,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td
                        colspan="9"
                        class="center"
                    >
                        Tidak ada transaksi penjualan.
                    </td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr class="total-row">
                <td
                    colspan="5"
                    class="right"
                >
                    TOTAL
                </td>

                <td class="center">
                    <?php echo e(number_format(
                        $totalItems
                    )); ?>

                </td>

                <td></td>
                <td></td>

                <td class="right nowrap">
                    Rp <?php echo e(number_format(
                        $totalRevenue,
                        0,
                        ',',
                        '.'
                    )); ?>

                </td>
            </tr>
        </tbody>
    </table>

    <div class="note">
        Satu nomor nota dapat muncul pada beberapa baris
        karena setiap menu di dalam nota ditampilkan sebagai
        detail terpisah. Jumlah transaksi dihitung berdasarkan
        nomor nota unik.
    </div>

    <div class="footer">
        Laporan dibuat otomatis oleh Jelang Koffie Dashboard

        &nbsp; | &nbsp;

        Halaman
        <span class="page-number"></span>
    </div>
</body>

</html><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\reports\sales-pdf.blade.php ENDPATH**/ ?>