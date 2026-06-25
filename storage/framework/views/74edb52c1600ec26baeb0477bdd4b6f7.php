<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>
        Laporan Harian Operasional #<?php echo e($closing->operating_day); ?>

    </title>

    <style>
        @page {
            size: A4 landscape;
            margin: 22px 26px 42px 26px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;

            color: #292524;

            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            line-height: 1.4;
        }

        .header {
            width: 100%;

            margin-bottom: 15px;
            padding-bottom: 12px;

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
            width: 62px;
        }

        .logo {
            width: 50px;
            height: 50px;

            object-fit: contain;
        }

        .brand {
            color: #6f4e37;

            font-size: 19px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .report-title {
            margin-top: 2px;

            color: #292524;

            font-size: 14px;
            font-weight: bold;
        }

        .report-date {
            margin-top: 3px;

            color: #78716c;

            font-size: 8px;
        }

        .operating-badge {
            display: inline-block;

            padding: 6px 10px;

            border: 1px solid #c8956c;
            border-radius: 5px;

            color: #4a2d20;
            background: #f7ede4;

            font-size: 8px;
            font-weight: bold;
        }

        .summary {
            width: 100%;

            margin-bottom: 8px;

            border-collapse: separate;
            border-spacing: 5px;
        }

        .summary td {
            width: 33.33%;

            padding: 10px;

            border: 1px solid #e7d9cc;

            background: #faf7f3;

            text-align: center;
            vertical-align: middle;
        }

        .summary-success {
            border-color: #bbf7d0 !important;
            background: #f0fdf4 !important;
        }

        .summary-danger {
            border-color: #fecaca !important;
            background: #fff1f2 !important;
        }

        .summary-info {
            border-color: #bae6fd !important;
            background: #f0f9ff !important;
        }

        .summary-warning {
            border-color: #fde68a !important;
            background: #fffbeb !important;
        }

        .summary-label {
            margin-bottom: 4px;

            color: #78716c;

            font-size: 7px;
            font-weight: bold;
            letter-spacing: 0.35px;
            text-transform: uppercase;
        }

        .summary-value {
            color: #292524;

            font-size: 14px;
            font-weight: bold;
        }

        .activity-summary {
            width: 100%;

            margin: 8px 0 14px;

            border-collapse: collapse;
        }

        .activity-summary td {
            width: 25%;

            padding: 7px 10px;

            border: 1px solid #e7e5e4;

            background: #fafaf9;
        }

        .activity-label {
            color: #78716c;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .activity-value {
            margin-top: 2px;

            color: #292524;
            font-size: 11px;
            font-weight: bold;
        }

        .info-box {
            margin-bottom: 14px;
            padding: 9px 11px;

            border-left: 4px solid #6f4e37;

            background: #faf7f3;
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
            width: 125px;

            color: #57534e;

            font-weight: bold;
        }

        .section {
            margin-top: 16px;
        }

        .section-title {
            margin: 0 0 7px;

            color: #4a2d20;

            font-size: 12px;
            font-weight: bold;
        }

        .section-description {
            margin: -4px 0 8px;

            color: #78716c;

            font-size: 7.5px;
        }

        .data-table {
            width: 100%;

            border-collapse: collapse;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .data-table th {
            padding: 6px;

            border: 1px solid #5c3d2b;

            color: #ffffff;
            background: #6f4e37;

            font-size: 7.5px;
            font-weight: bold;
            text-align: left;
        }

        .purchase-table th {
            border-color: #9f1239;
            background: #be123c;
        }

        .data-table td {
            padding: 5px 6px;

            border: 1px solid #e7e5e4;

            font-size: 8px;
            vertical-align: top;
        }

        .data-table tbody tr:nth-child(even) {
            background: #fafaf9;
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
            border-top: 2px solid #6f4e37;

            color: #292524;
            background: #f7ede4 !important;

            font-weight: bold;
        }

        .purchase-table .total-row td {
            border-top-color: #be123c;
            background: #fff1f2 !important;
        }

        .empty-row td {
            padding: 17px;

            color: #a8a29e;

            font-style: italic;
            text-align: center;
        }

        .notes {
            margin-top: 15px;
            padding: 9px 11px;

            border: 1px solid #fde68a;

            background: #fffbeb;
        }

        .notes-title {
            margin-bottom: 4px;

            color: #92400e;

            font-size: 8px;
            font-weight: bold;
        }

        .warning-note {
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

            border-top: 1px solid #e7e5e4;

            color: #a8a29e;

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
        $sales = $sales ?? collect();
        $purchases = $purchases ?? collect();

        $closingDate = $closing->closing_date
            ? $closing->closing_date
                ->copy()
                ->timezone('Asia/Makassar')
            : null;

        $closingTime = $closing->created_at
            ? $closing->created_at
                ->copy()
                ->timezone('Asia/Makassar')
            : null;

        $totalQuantity = (int) $sales->sum('quantity');
        $totalSales = (float) $sales->sum('total_price');

        $totalPurchaseQuantity = (float) $purchases->sum('quantity');
        $totalPurchases = (float) $purchases->sum('total_price');

        $formatQuantity = function ($value): string {
            $formatted = number_format(
                (float) $value,
                2,
                ',',
                '.'
            );

            return rtrim(
                rtrim($formatted, '0'),
                ','
            );
        };

        $paymentMethodLabel = function (?string $method): string {
            return match ($method) {
                'cash' => 'Tunai',
                'qris' => 'QRIS',
                'transfer' => 'Transfer Bank',
                'debit' => 'Kartu Debit',
                'credit' => 'Kartu Kredit',
                'e-wallet' => 'E-Wallet',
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists(public_path('images/logo.png'))): ?>
                        <img
                            src="<?php echo e(public_path('images/logo.png')); ?>"
                            alt="Logo Jelang Koffie"
                            class="logo"
                        >
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>

                <td>
                    <div class="brand">
                        JELANG KOFFIE
                    </div>

                    <div class="report-title">
                        Laporan Penutupan Kas Harian
                    </div>

                    <div class="report-date">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($closingDate): ?>
                            <?php echo e($closingDate
                                ->locale('id')
                                ->isoFormat(
                                    'dddd, D MMMM Y'
                                )); ?>

                        <?php else: ?>
                            Tanggal tidak tersedia
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </td>

                <td class="text-right">
                    <span class="operating-badge">
                        Hari Operasional
                        #<?php echo e($closing->operating_day); ?>

                    </span>
                </td>
            </tr>
        </table>
    </div>

    
    <table class="summary">
        <tr>
            <td class="summary-success">
                <div class="summary-label">
                    Total Pendapatan
                </div>

                <div class="summary-value">
                    Rp <?php echo e(number_format(
                        (float) $closing->total_revenue,
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td class="summary-success">
                <div class="summary-label">
                    Pendapatan Tunai
                </div>

                <div class="summary-value">
                    Rp <?php echo e(number_format(
                        (float) (
                            $closing->cash_revenue ?? 0
                        ),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td class="summary-danger">
                <div class="summary-label">
                    Total Pembelian
                </div>

                <div class="summary-value">
                    Rp <?php echo e(number_format(
                        (float) (
                            $closing->total_purchases ?? 0
                        ),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>
        </tr>
    </table>

    
    <table class="summary">
        <tr>
            <td class="summary-danger">
                <div class="summary-label">
                    Pembelian Tunai
                </div>

                <div class="summary-value">
                    Rp <?php echo e(number_format(
                        (float) (
                            $closing->cash_purchases ?? 0
                        ),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td class="summary-info">
                <div class="summary-label">
                    Selisih Pendapatan & Pembelian
                </div>

                <div class="summary-value">
                    Rp <?php echo e(number_format(
                        (float) $closing->total_revenue
                        -
                        (float) (
                            $closing->total_purchases ?? 0
                        ),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td class="summary-warning">
                <div class="summary-label">
                    Arus Kas Tunai
                </div>

                <div class="summary-value">
                    Rp <?php echo e(number_format(
                        (float) (
                            $closing->net_cash_flow ?? 0
                        ),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>
        </tr>
    </table>

    
    <table class="activity-summary">
        <tr>
            <td>
                <div class="activity-label">
                    Transaksi Penjualan
                </div>

                <div class="activity-value">
                    <?php echo e(number_format(
                        (int) $closing->total_transactions,
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td>
                <div class="activity-label">
                    Item Terjual
                </div>

                <div class="activity-value">
                    <?php echo e(number_format(
                        (int) $closing->total_items,
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td>
                <div class="activity-label">
                    Catatan Pembelian
                </div>

                <div class="activity-value">
                    <?php echo e(number_format(
                        (int) (
                            $closing->total_purchase_records
                            ?? $purchases->count()
                        ),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>

            <td>
                <div class="activity-label">
                    Total Data Laporan
                </div>

                <div class="activity-value">
                    <?php echo e(number_format(
                        $sales->count()
                        + $purchases->count(),
                        0,
                        ',',
                        '.'
                    )); ?>

                </div>
            </td>
        </tr>
    </table>

    
    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="info-label">
                    Ditutup oleh
                </td>

                <td>
                    :
                    <?php echo e($closing->closedBy?->name
                        ?? 'Pengguna tidak tersedia'); ?>

                </td>
            </tr>

            <tr>
                <td class="info-label">
                    Waktu penutupan
                </td>

                <td>
                    :
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($closingTime): ?>
                        <?php echo e($closingTime->format(
                            'H:i:s'
                        )); ?>

                        WITA
                    <?php else: ?>
                        -
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
            </tr>

            <tr>
                <td class="info-label">
                    Data penjualan
                </td>

                <td>
                    :
                    <?php echo e(number_format(
                        $sales->count(),
                        0,
                        ',',
                        '.'
                    )); ?>

                    transaksi
                </td>
            </tr>

            <tr>
                <td class="info-label">
                    Data pembelian
                </td>

                <td>
                    :
                    <?php echo e(number_format(
                        $purchases->count(),
                        0,
                        ',',
                        '.'
                    )); ?>

                    pembelian
                </td>
            </tr>
        </table>
    </div>

    
    <div class="section">
        <h3 class="section-title">
            Rincian Penjualan
        </h3>

        <p class="section-description">
            Seluruh transaksi penjualan lunas pada periode closing.
        </p>

        <table class="data-table">
            <thead>
                <tr>
                    <th
                        class="text-center"
                        style="width: 28px;"
                    >
                        No
                    </th>

                    <th style="width: 50px;">
                        Waktu
                    </th>

                    <th>
                        Menu
                    </th>

                    <th style="width: 82px;">
                        Kategori
                    </th>

                    <th style="width: 75px;">
                        Metode
                    </th>

                    <th
                        class="text-center"
                        style="width: 38px;"
                    >
                        Qty
                    </th>

                    <th
                        class="text-right"
                        style="width: 82px;"
                    >
                        Harga Satuan
                    </th>

                    <th
                        class="text-right"
                        style="width: 87px;"
                    >
                        Total
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center">
                            <?php echo e($index + 1); ?>

                        </td>

                        <td class="nowrap">
                            <?php echo e($sale->transaction_date
                                ? $sale->transaction_date
                                    ->copy()
                                    ->timezone(
                                        'Asia/Makassar'
                                    )
                                    ->format('H:i')
                                : '-'); ?>

                        </td>

                        <td>
                            <?php echo e($sale->menu?->name
                                ?? 'Menu tidak tersedia'); ?>

                        </td>

                        <td>
                            <?php echo e($sale->menu?->category
                                ?? '-'); ?>

                        </td>

                        <td>
                            <?php echo e($paymentMethodLabel(
                                $sale->payment_method
                            )); ?>

                        </td>

                        <td class="text-center">
                            <?php echo e(number_format(
                                (int) $sale->quantity,
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>

                        <td class="text-right nowrap">
                            Rp <?php echo e(number_format(
                                (float) (
                                    $sale->unit_price
                                    ??
                                    (
                                        (float) $sale->total_price
                                        /
                                        max(
                                            1,
                                            (int) $sale->quantity
                                        )
                                    )
                                ),
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>

                        <td class="text-right nowrap">
                            Rp <?php echo e(number_format(
                                (float) $sale->total_price,
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="8">
                            Tidak ada transaksi penjualan
                            pada periode penutupan ini.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <tr class="total-row">
                    <td
                        colspan="5"
                        class="text-right"
                    >
                        TOTAL PENJUALAN
                    </td>

                    <td class="text-center">
                        <?php echo e(number_format(
                            $totalQuantity,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </td>

                    <td></td>

                    <td class="text-right nowrap">
                        Rp <?php echo e(number_format(
                            $totalSales,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    
    <div class="section">
        <h3 class="section-title">
            Rincian Pembelian
        </h3>

        <p class="section-description">
            Seluruh pembelian lunas pada periode closing.
        </p>

        <table class="data-table purchase-table">
            <thead>
                <tr>
                    <th
                        class="text-center"
                        style="width: 28px;"
                    >
                        No
                    </th>

                    <th style="width: 50px;">
                        Waktu
                    </th>

                    <th>
                        Barang/Bahan
                    </th>

                    <th style="width: 105px;">
                        Supplier
                    </th>

                    <th style="width: 75px;">
                        Metode
                    </th>

                    <th
                        class="text-right"
                        style="width: 65px;"
                    >
                        Jumlah
                    </th>

                    <th
                        class="text-right"
                        style="width: 82px;"
                    >
                        Harga Satuan
                    </th>

                    <th
                        class="text-right"
                        style="width: 87px;"
                    >
                        Total
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="text-center">
                            <?php echo e($index + 1); ?>

                        </td>

                        <td class="nowrap">
                            <?php echo e($purchase->purchase_date
                                ? $purchase->purchase_date
                                    ->copy()
                                    ->timezone(
                                        'Asia/Makassar'
                                    )
                                    ->format('H:i')
                                : '-'); ?>

                        </td>

                        <td>
                            <?php echo e($purchase->item_name); ?>

                        </td>

                        <td>
                            <?php echo e($purchase->supplier_name); ?>

                        </td>

                        <td>
                            <?php echo e($paymentMethodLabel(
                                $purchase->payment_method
                            )); ?>

                        </td>

                        <td class="text-right nowrap">
                            <?php echo e($formatQuantity(
                                $purchase->quantity
                            )); ?>


                            <?php echo e($purchase->unit); ?>

                        </td>

                        <td class="text-right nowrap">
                            Rp <?php echo e(number_format(
                                (float) $purchase->unit_price,
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>

                        <td class="text-right nowrap">
                            Rp <?php echo e(number_format(
                                (float) $purchase->total_price,
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="8">
                            Tidak ada pembelian pada
                            periode penutupan ini.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <tr class="total-row">
                    <td
                        colspan="5"
                        class="text-right"
                    >
                        TOTAL PEMBELIAN
                    </td>

                    <td class="text-right">
                        <?php echo e($formatQuantity(
                            $totalPurchaseQuantity
                        )); ?>

                    </td>

                    <td></td>

                    <td class="text-right nowrap">
                        Rp <?php echo e(number_format(
                            $totalPurchases,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($closing->notes): ?>
        <div class="notes">
            <div class="notes-title">
                Catatan Penutupan
            </div>

            <div>
                <?php echo e($closing->notes); ?>

            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="warning-note">
        Selisih pendapatan dan pembelian bukan laba bersih
        karena belum memperhitungkan stok bahan tersisa,
        gaji, listrik, sewa, pajak, dan biaya operasional lainnya.
    </div>

    
    <div class="footer">
        Dicetak pada
        <?php echo e(now()
            ->timezone('Asia/Makassar')
            ->locale('id')
            ->isoFormat('D MMMM Y, HH:mm')); ?>

        WITA

        &nbsp; | &nbsp;

        Jelang Koffie Dashboard

        &nbsp; | &nbsp;

        Halaman
        <span class="page-number"></span>
    </div>
</body>

</html><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\reports\daily-closing-pdf.blade.php ENDPATH**/ ?>