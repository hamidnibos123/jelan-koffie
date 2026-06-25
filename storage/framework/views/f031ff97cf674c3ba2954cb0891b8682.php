<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>
        Laporan Business Intelligence Jelang Koffie
    </title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 28px 42px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;

            color: #34261e;

            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            line-height: 1.45;
        }

        .page-break {
            page-break-before: always;
        }

        .avoid-break {
            page-break-inside: avoid;
        }

        .header {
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

        .logo-column {
            width: 65px;
        }

        .logo {
            width: 52px;
            height: 52px;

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

            font-size: 13px;
            font-weight: bold;
        }

        .report-subtitle {
            margin-top: 4px;

            color: #75665b;

            font-size: 8px;
        }

        .header-badge {
            display: inline-block;

            padding: 6px 10px;

            border: 1px solid #d5b99f;
            border-radius: 4px;

            color: #6f4e37;
            background: #faf2eb;

            font-size: 8px;
            font-weight: bold;
        }

        .section {
            margin-top: 15px;
        }

        .section-title {
            margin-bottom: 7px;
            padding-bottom: 5px;

            border-bottom: 2px solid #d8c3b2;

            color: #5b3d2b;

            font-size: 12px;
            font-weight: bold;
        }

        .section-description {
            margin-top: -3px;
            margin-bottom: 8px;

            color: #7d7067;

            font-size: 7.5px;
        }

        .period-box {
            margin-bottom: 13px;
            padding: 9px 11px;

            border: 1px solid #dfcdbd;
            border-radius: 5px;

            background: #faf6f2;
        }

        .period-table {
            width: 100%;

            border-collapse: collapse;
        }

        .period-table td {
            padding: 2px 6px;

            border: none;
        }

        .period-label {
            width: 140px;

            color: #806f63;

            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .period-value {
            color: #38281f;

            font-weight: bold;
        }

        .summary-table {
            width: 100%;

            border-collapse: separate;
            border-spacing: 6px 0;
        }

        .summary-table td {
            width: 25%;

            padding: 10px;

            border: 1px solid #e3d5c9;
            border-radius: 4px;

            vertical-align: top;
        }

        .summary-label {
            color: #786960;

            font-size: 6.8px;
            font-weight: bold;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .summary-value {
            margin-top: 5px;

            color: #2f2119;

            font-size: 11px;
            font-weight: bold;
        }

        .summary-description {
            margin-top: 4px;

            color: #766960;

            font-size: 7px;
            line-height: 1.45;
        }

        .tone-success {
            border-top: 4px solid #059669 !important;
            background: #ecfdf5;
        }

        .tone-danger {
            border-top: 4px solid #e11d48 !important;
            background: #fff1f2;
        }

        .tone-warning {
            border-top: 4px solid #d97706 !important;
            background: #fffbeb;
        }

        .tone-opportunity {
            border-top: 4px solid #7c3aed !important;
            background: #f5f3ff;
        }

        .tone-info {
            border-top: 4px solid #0284c7 !important;
            background: #f0f9ff;
        }

        .tone-neutral {
            border-top: 4px solid #64748b !important;
            background: #f8fafc;
        }

        .recommendation {
            margin-top: 8px;
            padding: 10px 12px;

            border: 1px solid #c9b098;
            border-left: 5px solid #6f4e37;
            border-radius: 4px;

            background: #faf4ee;
        }

        .recommendation-label {
            color: #6f4e37;

            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .recommendation-value {
            margin-top: 4px;

            color: #33241b;

            font-size: 9px;
            font-weight: bold;
            line-height: 1.55;
        }

        .recommendation-description {
            margin-top: 3px;

            color: #75675d;

            font-size: 7px;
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
            padding: 6px 5px;

            border: 1px solid #5c3d2b;

            color: #ffffff;
            background: #6f4e37;

            font-size: 7px;
            font-weight: bold;
            text-align: left;
        }

        .data-table td {
            padding: 5px;

            border: 1px solid #e6ddd5;

            font-size: 7.2px;
            vertical-align: top;
        }

        .data-table tbody tr:nth-child(even) {
            background: #fcf9f6;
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

        .status {
            display: inline-block;

            padding: 3px 6px;

            border-radius: 8px;

            font-size: 6.5px;
            font-weight: bold;
        }

        .status-success {
            color: #047857;
            background: #d1fae5;
        }

        .status-danger {
            color: #be123c;
            background: #ffe4e6;
        }

        .status-warning {
            color: #b45309;
            background: #fef3c7;
        }

        .status-info {
            color: #0369a1;
            background: #e0f2fe;
        }

        .status-neutral {
            color: #475569;
            background: #e2e8f0;
        }

        .readiness-box {
            margin-bottom: 10px;
            padding: 10px;

            border: 1px solid #d9c7b7;
            border-radius: 4px;

            background: #faf6f2;
        }

        .readiness-score {
            color: #6f4e37;

            font-size: 22px;
            font-weight: bold;
        }

        .readiness-label {
            color: #403029;

            font-size: 10px;
            font-weight: bold;
        }

        .formula-box {
            margin-top: 6px;
            padding: 7px 9px;

            border: 1px dashed #ceb9a8;

            color: #5d4c42;
            background: #faf8f6;

            font-family: DejaVu Sans Mono, monospace;
            font-size: 6.8px;
        }

        .support-card {
            margin-bottom: 10px;
            padding: 9px;

            border: 1px solid #e3d7cd;
            border-radius: 4px;

            page-break-inside: avoid;
        }

        .support-title {
            color: #5e402e;

            font-size: 9px;
            font-weight: bold;
        }

        .support-description {
            margin-top: 2px;
            margin-bottom: 6px;

            color: #7a6c63;

            font-size: 7px;
        }

        .support-table {
            width: 100%;

            border-collapse: collapse;
        }

        .support-table td {
            padding: 4px 6px;

            border: 1px solid #eee5de;
        }

        .support-table td:first-child {
            width: 38%;

            color: #776960;
            background: #faf8f6;

            font-weight: bold;
        }

        .support-result {
            margin-top: 6px;

            color: #6f4e37;

            font-size: 8px;
            font-weight: bold;
        }

        .insight {
            margin-bottom: 9px;
            padding: 9px 10px;

            border: 1px solid #e1d5cc;
            border-left: 5px solid #6f4e37;
            border-radius: 4px;

            page-break-inside: avoid;
        }

        .insight-title {
            color: #3a2a21;

            font-size: 9px;
            font-weight: bold;
        }

        .insight-type {
            margin-left: 5px;

            color: #806b5c;

            font-size: 6.5px;
            font-weight: normal;
            text-transform: uppercase;
        }

        .insight-grid {
            width: 100%;

            margin-top: 6px;

            border-collapse: separate;
            border-spacing: 5px;
        }

        .insight-grid td {
            width: 50%;

            padding: 6px;

            border: 1px solid #eee5de;

            vertical-align: top;
        }

        .insight-label {
            color: #7b6b60;

            font-size: 6.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .insight-text {
            margin-top: 3px;

            color: #45342a;

            font-size: 7px;
        }

        .insight-recommendation {
            margin-top: 6px;
            padding: 6px 8px;

            color: #503626;
            background: #faf1e9;

            font-size: 7px;
            font-weight: bold;
        }

        .note {
            margin-top: 12px;
            padding: 8px 10px;

            border: 1px solid #bae6fd;

            color: #075985;
            background: #f0f9ff;

            font-size: 7px;
        }

        .warning-note {
            margin-top: 8px;
            padding: 8px 10px;

            border: 1px solid #fde68a;

            color: #92400e;
            background: #fffbeb;

            font-size: 7px;
        }

        .footer {
            position: fixed;
            right: 0;
            bottom: -28px;
            left: 0;

            padding-top: 7px;

            border-top: 1px solid #e3d9d1;

            color: #8a7c72;

            font-size: 6.5px;
            text-align: center;
        }

        .page-number::after {
            content: counter(page);
        }
    </style>
</head>

<body>
    <?php
        $period =
            $analysis['period'] ?? [];

        $kpis =
            $analysis['kpis'] ?? [];

        $decisionSummary =
            $analysis['decision_summary'] ?? [];

        $supportingData =
            $analysis['supporting_data'] ?? [];

        $dataReadiness =
            $analysis['data_readiness'] ?? [];

        $trend =
            $analysis['trend_analysis'] ?? [];

        $forecast =
            $trend['forecast'] ?? [];

        $insights =
            $analysis['insights'] ?? [];

        $menuPerformance =
            $analysis['menu_performance'] ?? [];

        $heatmap =
            $analysis['heatmap'] ?? [];

        $methods =
            $analysis['methods'] ?? [];

        $summaryItems = collect(
            $decisionSummary
        )->except('recommendation');

        $recommendation =
            $decisionSummary['recommendation'] ?? null;

        $toneClass = function (
            ?string $tone
        ): string {
            return match ($tone) {
                'success' =>
                    'tone-success',

                'danger' =>
                    'tone-danger',

                'warning' =>
                    'tone-warning',

                'opportunity' =>
                    'tone-opportunity',

                'info' =>
                    'tone-info',

                default =>
                    'tone-neutral',
            };
        };

        $statusClass = function (
            ?string $type
        ): string {
            return match ($type) {
                'success',
                'opportunity' =>
                    'status-success',

                'danger' =>
                    'status-danger',

                'warning' =>
                    'status-warning',

                'info',
                'closing_note' =>
                    'status-info',

                default =>
                    'status-neutral',
            };
        };

        $statusLabel = function (
            ?string $type
        ): string {
            return match ($type) {
                'success' =>
                    'Performa Baik',

                'opportunity' =>
                    'Peluang',

                'danger' =>
                    'Peringatan',

                'warning' =>
                    'Perlu Perhatian',

                'closing_note' =>
                    'Catatan Admin',

                default =>
                    'Informasi',
            };
        };

        $topTimeSlots = collect(
            $heatmap['days'] ?? []
        )
            ->flatMap(
                function (
                    array $day
                ): array {
                    return collect(
                        $day['cells'] ?? []
                    )
                        ->map(
                            fn (
                                array $cell
                            ): array => [
                                'day' =>
                                    $day['name'],

                                'hour' =>
                                    $cell['hour'],

                                'count' =>
                                    $cell['count'],
                            ]
                        )
                        ->all();
                }
            )
            ->filter(
                fn (
                    array $item
                ): bool =>
                    $item['count'] > 0
            )
            ->sortByDesc('count')
            ->take(5)
            ->values();
    ?>

    
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="logo-column">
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

                    <div class="report-title">
                        Laporan Business Intelligence
                        & Decision Support
                    </div>

                    <div class="report-subtitle">
                        Analisis otomatis berbasis data
                        transaksi, penjualan, dan pembelian
                    </div>
                </td>

                <td class="right">
                    <span class="header-badge">
                        Laporan Owner
                    </span>
                </td>
            </tr>
        </table>
    </div>

    
    <div class="period-box">
        <table class="period-table">
            <tr>
                <td class="period-label">
                    Periode Analisis
                </td>

                <td class="period-value">
                    <?php echo e($period['label'] ?? '-'); ?>

                </td>

                <td class="period-label">
                    Periode Pembanding
                </td>

                <td class="period-value">
                    <?php echo e($period['previous_label']
                        ?? '-'); ?>

                </td>
            </tr>

            <tr>
                <td class="period-label">
                    Rentang Data
                </td>

                <td class="period-value">
                    <?php echo e($period['start'] ?? '-'); ?>

                    sampai
                    <?php echo e($period['end'] ?? '-'); ?>

                    WITA
                </td>

                <td class="period-label">
                    Dibuat Oleh
                </td>

                <td class="period-value">
                    <?php echo e($generatedBy); ?>

                </td>
            </tr>

            <tr>
                <td class="period-label">
                    Waktu Cetak
                </td>

                <td class="period-value">
                    <?php echo e($generatedAt
                        ->timezone(
                            'Asia/Makassar'
                        )
                        ->format(
                            'd/m/Y H:i:s'
                        )); ?>

                    WITA
                </td>

                <td class="period-label">
                    Kesiapan Analisis
                </td>

                <td class="period-value">
                    <?php echo e($dataReadiness['score']
                        ?? 0); ?>%
                    —
                    <?php echo e($dataReadiness['label']
                        ?? 'Belum tersedia'); ?>

                </td>
            </tr>
        </table>
    </div>

    
    <div class="section">
        <div class="section-title">
            1. Ringkasan Keputusan Owner
        </div>

        <div class="section-description">
            Kesimpulan utama yang dirangkum dari indikator
            bisnis, performa menu, pola waktu, dan insight otomatis.
        </div>

        <table class="summary-table">
            <tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $summaryItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $summary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td
                        class="<?php echo e($toneClass(
                            $summary['tone']
                                ?? null
                        )); ?>"
                    >
                        <div class="summary-label">
                            <?php echo e($summary['label']); ?>

                        </div>

                        <div class="summary-value">
                            <?php echo e($summary['value']); ?>

                        </div>

                        <div
                            class="summary-description"
                        >
                            <?php echo e($summary['description']); ?>

                        </div>
                    </td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tr>
        </table>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recommendation): ?>
            <div class="recommendation">
                <div
                    class="recommendation-label"
                >
                    <?php echo e($recommendation['label']); ?>

                </div>

                <div
                    class="recommendation-value"
                >
                    <?php echo e($recommendation['value']); ?>

                </div>

                <div
                    class="recommendation-description"
                >
                    <?php echo e($recommendation[
                        'description'
                    ]); ?>

                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="section">
        <div class="section-title">
            2. Executive Summary
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        Indikator
                    </th>

                    <th>
                        Nilai Saat Ini
                    </th>

                    <th>
                        Perbandingan
                    </th>

                    <th>
                        Keterangan
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kpi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $growth =
                            $kpi['growth']
                            ?? null;

                        $comparison = $growth !== null
                            ? sprintf(
                                '%s%s%%',
                                $growth > 0
                                    ? '+'
                                    : '',
                                number_format(
                                    $growth,
                                    1,
                                    ',',
                                    '.'
                                )
                            )
                            : (
                                $kpi['comparison']
                                ?? 'Belum ada data pembanding'
                            );
                    ?>

                    <tr>
                        <td>
                            <strong>
                                <?php echo e($kpi['label']); ?>

                            </strong>
                        </td>

                        <td>
                            <strong>
                                <?php echo e($kpi['value']); ?>

                            </strong>
                        </td>

                        <td>
                            <?php echo e($comparison); ?>

                        </td>

                        <td>
                            <?php echo e($kpi['description']); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="section">
        <div class="section-title">
            3. Data Pendukung dan Dasar Perhitungan
        </div>

        <div class="section-description">
            Bagian ini menunjukkan sumber angka, formula,
            dan hasil yang mendukung kesimpulan sistem.
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $supportingData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $support): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="support-card">
                <div class="support-title">
                    <?php echo e($support['title']); ?>

                </div>

                <div class="support-description">
                    <?php echo e($support['description']); ?>

                </div>

                <table class="support-table">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $support['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php echo e($row['label']); ?>

                            </td>

                            <td>
                                <strong>
                                    <?php echo e($row['value']); ?>

                                </strong>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </table>

                <div class="formula-box">
                    <?php echo e($support['formula']); ?>

                </div>

                <div class="support-result">
                    Hasil:
                    <?php echo e($support['result']); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="page-break"></div>

    
    <div class="section">
        <div class="section-title">
            4. Kualitas Data dan Kesiapan Metode
        </div>

        <div class="readiness-box">
            <table
                style="width: 100%; border-collapse: collapse;"
            >
                <tr>
                    <td
                        style="width: 100px; border: none;"
                    >
                        <div class="readiness-score">
                            <?php echo e($dataReadiness['score']
                                ?? 0); ?>%
                        </div>
                    </td>

                    <td style="border: none;">
                        <div class="readiness-label">
                            <?php echo e($dataReadiness['label']
                                ?? 'Belum Tersedia'); ?>

                        </div>

                        <div
                            style="
                                margin-top: 3px;
                                color: #71635a;
                            "
                        >
                            <?php echo e($dataReadiness[
                                'description'
                            ] ?? '-'); ?>

                        </div>

                        <div
                            style="
                                margin-top: 4px;
                                color: #806f64;
                            "
                        >
                            Metode tersedia:
                            <?php echo e($dataReadiness[
                                'available_methods'
                            ] ?? 0); ?>

                            dari
                            <?php echo e($dataReadiness[
                                'total_methods'
                            ] ?? 0); ?>.
                            Periode aktif:
                            <?php echo e($dataReadiness[
                                'non_zero_points'
                            ] ?? 0); ?>

                            dari
                            <?php echo e($dataReadiness[
                                'total_points'
                            ] ?? 0); ?>.
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        Metode
                    </th>

                    <th class="center">
                        Status
                    </th>

                    <th>
                        Kondisi Data
                    </th>

                    <th>
                        Persyaratan
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dataReadiness['methods']
                        ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong>
                                <?php echo e($method['name']); ?>

                            </strong>
                        </td>

                        <td class="center">
                            <span
                                class="status <?php echo e($method['available']
                                    ? 'status-success'
                                    : 'status-danger'); ?>"
                            >
                                <?php echo e($method['available']
                                    ? 'Tersedia'
                                    : 'Belum Tersedia'); ?>

                            </span>
                        </td>

                        <td>
                            <?php echo e($method['status_text']); ?>

                        </td>

                        <td>
                            <?php echo e($method['requirement']); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="section">
        <div class="section-title">
            5. Analisis Tren, Anomali, dan Proyeksi
        </div>

        <table class="summary-table">
            <tr>
                <td class="tone-info">
                    <div class="summary-label">
                        Granularitas
                    </div>

                    <div class="summary-value">
                        <?php echo e($trend[
                            'granularity_label'
                        ] ?? '-'); ?>

                    </div>

                    <div class="summary-description">
                        Tingkat pengelompokan data.
                    </div>
                </td>

                <td class="tone-opportunity">
                    <div class="summary-label">
                        Moving Average
                    </div>

                    <div class="summary-value">
                        <?php echo e($trend[
                            'moving_average_window'
                        ] ?? 0); ?>

                        periode
                    </div>

                    <div class="summary-description">
                        Jendela data untuk menghaluskan tren.
                    </div>
                </td>

                <td class="tone-warning">
                    <div class="summary-label">
                        Anomali Terdeteksi
                    </div>

                    <div class="summary-value">
                        <?php echo e($trend[
                            'anomaly_count'
                        ] ?? 0); ?>

                    </div>

                    <div class="summary-description">
                        Periode dengan nilai |Z| ≥ 2.
                    </div>
                </td>

                <td class="tone-success">
                    <div class="summary-label">
                        Proyeksi Berikutnya
                    </div>

                    <div class="summary-value">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                            $forecast['available']
                            ?? false
                        ): ?>
                            Rp <?php echo e(number_format(
                                $forecast[
                                    'next_value'
                                ] ?? 0,
                                0,
                                ',',
                                '.'
                            )); ?>

                        <?php else: ?>
                            Belum tersedia
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="summary-description">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                            $forecast['available']
                            ?? false
                        ): ?>
                            <?php echo e($forecast[
                                'direction'
                            ] ?? '-'); ?>

                            • R²
                            <?php echo e(number_format(
                                $forecast[
                                    'r_squared'
                                ] ?? 0,
                                2,
                                ',',
                                '.'
                            )); ?>

                        <?php else: ?>
                            Data historis belum mencukupi.
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>

        <div
            class="warning-note"
        >
            Proyeksi regresi linear merupakan estimasi
            berdasarkan pola historis dan tidak boleh
            dianggap sebagai nilai pendapatan yang pasti.
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
            ! empty(
                $trend['points']
            )
        ): ?>
            <div
                style="
                    margin-top: 10px;
                    font-weight: bold;
                "
            >
                Data Tren Terakhir
            </div>

            <table
                class="data-table"
                style="margin-top: 5px;"
            >
                <thead>
                    <tr>
                        <th>
                            Periode
                        </th>

                        <th class="right">
                            Pendapatan
                        </th>

                        <th class="right">
                            Moving Average
                        </th>

                        <th class="right">
                            Z-Score
                        </th>

                        <th>
                            Kesimpulan
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = collect(
                            $trend['points']
                        )
                            ->take(-12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php echo e($point['label']); ?>

                            </td>

                            <td class="right nowrap">
                                Rp <?php echo e(number_format(
                                    $point['revenue'],
                                    0,
                                    ',',
                                    '.'
                                )); ?>

                            </td>

                            <td class="right nowrap">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    $point[
                                        'moving_average'
                                    ] !== null
                                ): ?>
                                    Rp <?php echo e(number_format(
                                        $point[
                                            'moving_average'
                                        ],
                                        0,
                                        ',',
                                        '.'
                                    )); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td class="right">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                    $point['z_score']
                                    !== null
                                ): ?>
                                    <?php echo e(number_format(
                                        $point[
                                            'z_score'
                                        ],
                                        2,
                                        ',',
                                        '.'
                                    )); ?>

                                <?php else: ?>
                                    -
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>

                            <td>
                                <?php echo e($point[
                                    'anomaly_status'
                                ]); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="section">
        <div class="section-title">
            6. Analisis Pareto dan Performa Menu
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="center">
                        No
                    </th>

                    <th>
                        Menu
                    </th>

                    <th>
                        Kategori
                    </th>

                    <th class="right">
                        Item
                    </th>

                    <th class="right">
                        Nota
                    </th>

                    <th class="right">
                        Pendapatan
                    </th>

                    <th class="right">
                        Kontribusi
                    </th>

                    <th class="center">
                        ABC
                    </th>

                    <th>
                        Matriks Performa
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = array_slice(
                        $menuPerformance,
                        0,
                        15
                    ); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="center">
                            <?php echo e($loop->iteration); ?>

                        </td>

                        <td>
                            <strong>
                                <?php echo e($menu['name']); ?>

                            </strong>
                        </td>

                        <td>
                            <?php echo e($menu['category']); ?>

                        </td>

                        <td class="right">
                            <?php echo e(number_format(
                                $menu['quantity'],
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>

                        <td class="right">
                            <?php echo e(number_format(
                                $menu[
                                    'transactions'
                                ],
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>

                        <td class="right nowrap">
                            Rp <?php echo e(number_format(
                                $menu['revenue'],
                                0,
                                ',',
                                '.'
                            )); ?>

                        </td>

                        <td class="right">
                            <?php echo e(number_format(
                                $menu[
                                    'contribution'
                                ],
                                1,
                                ',',
                                '.'
                            )); ?>%
                        </td>

                        <td class="center">
                            <strong>
                                <?php echo e($menu['abc']); ?>

                            </strong>
                        </td>

                        <td>
                            <?php echo e($menu['matrix']); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td
                            colspan="9"
                            class="center"
                        >
                            Belum terdapat data menu.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="section avoid-break">
        <div class="section-title">
            7. Pola Waktu Transaksi
        </div>

        <?php
            $peak =
                $heatmap['peak'] ?? [];
        ?>

        <div class="period-box">
            <table class="period-table">
                <tr>
                    <td class="period-label">
                        Jam Puncak
                    </td>

                    <td class="period-value">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                            ($peak['transactions']
                                ?? 0) > 0
                        ): ?>
                            <?php echo e($peak['day_name']); ?>,
                            <?php echo e(sprintf(
                                '%02d:00',
                                $peak['hour']
                            )); ?>

                            –
                            <?php echo e(sprintf(
                                '%02d:00',
                                (
                                    $peak['hour']
                                    + 1
                                ) % 24
                            )); ?>

                            WITA
                        <?php else: ?>
                            Belum tersedia
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>

                    <td class="period-label">
                        Jumlah Nota
                    </td>

                    <td class="period-value">
                        <?php echo e(number_format(
                            $peak[
                                'transactions'
                            ] ?? 0,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </td>
                </tr>
            </table>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($topTimeSlots->isNotEmpty()): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="center">
                            Peringkat
                        </th>

                        <th>
                            Hari
                        </th>

                        <th>
                            Rentang Waktu
                        </th>

                        <th class="right">
                            Jumlah Nota
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $topTimeSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $timeSlot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="center">
                                <?php echo e($loop->iteration); ?>

                            </td>

                            <td>
                                <?php echo e($timeSlot['day']); ?>

                            </td>

                            <td>
                                <?php echo e(sprintf(
                                    '%02d:00',
                                    $timeSlot['hour']
                                )); ?>

                                –
                                <?php echo e(sprintf(
                                    '%02d:00',
                                    (
                                        $timeSlot['hour']
                                        + 1
                                    ) % 24
                                )); ?>

                                WITA
                            </td>

                            <td class="right">
                                <?php echo e(number_format(
                                    $timeSlot['count'],
                                    0,
                                    ',',
                                    '.'
                                )); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div class="page-break"></div>

    
    <div class="section">
        <div class="section-title">
            8. Automated Business Insights
        </div>

        <div class="section-description">
            Insight berikut berisi temuan, bukti data,
            interpretasi, rekomendasi, dan metode analisis.
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $insights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="insight">
                <div class="insight-title">
                    <?php echo e($insight['title']); ?>


                    <span
                        class="insight-type"
                    >
                        <?php echo e($statusLabel(
                            $insight['type']
                                ?? null
                        )); ?>

                    </span>
                </div>

                <table class="insight-grid">
                    <tr>
                        <td>
                            <div
                                class="insight-label"
                            >
                                Temuan
                            </div>

                            <div
                                class="insight-text"
                            >
                                <?php echo e($insight[
                                    'finding'
                                ]); ?>

                            </div>
                        </td>

                        <td>
                            <div
                                class="insight-label"
                            >
                                Bukti Data
                            </div>

                            <div
                                class="insight-text"
                            >
                                <?php echo e($insight[
                                    'evidence'
                                ]); ?>

                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <div
                                class="insight-label"
                            >
                                Interpretasi
                            </div>

                            <div
                                class="insight-text"
                            >
                                <?php echo e($insight[
                                    'interpretation'
                                ]); ?>

                            </div>
                        </td>

                        <td>
                            <div
                                class="insight-label"
                            >
                                Dasar Analisis
                            </div>

                            <div
                                class="insight-text"
                            >
                                Metode:
                                <?php echo e($insight[
                                    'method'
                                ]['name']); ?>


                                <br>

                                Formula:
                                <?php echo e($insight[
                                    'method'
                                ]['formula']); ?>


                                <br>

                                Hasil:
                                <?php echo e($insight[
                                    'method'
                                ]['result']); ?>

                            </div>
                        </td>
                    </tr>
                </table>

                <div
                    class="insight-recommendation"
                >
                    Rekomendasi:
                    <?php echo e($insight[
                        'recommendation'
                    ]); ?>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <div class="section">
        <div class="section-title">
            9. Transparansi Metode Analisis
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>
                        Metode
                    </th>

                    <th>
                        Tujuan
                    </th>

                    <th>
                        Rumus / Aturan
                    </th>
                </tr>
            </thead>

            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong>
                                <?php echo e($method['name']); ?>

                            </strong>
                        </td>

                        <td>
                            <?php echo e($method['purpose']); ?>

                        </td>

                        <td>
                            <?php echo e($method['formula']); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $trend['methodology']
                        ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong>
                                <?php echo e($method['name']); ?>

                            </strong>
                        </td>

                        <td>
                            <?php echo e($method['purpose']); ?>

                        </td>

                        <td>
                            <?php echo e($method['formula']); ?>

                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="note">
        Laporan ini digunakan sebagai pendukung keputusan
        Owner. Hasil analisis tidak menggantikan keputusan
        manajerial dan tetap perlu mempertimbangkan kondisi
        operasional yang tidak seluruhnya tercatat dalam sistem.
    </div>

    <div class="footer">
        Jelang Koffie Business Intelligence
        & Decision Support

        &nbsp; | &nbsp;

        Dicetak
        <?php echo e($generatedAt
            ->timezone(
                'Asia/Makassar'
            )
            ->format(
                'd/m/Y H:i'
            )); ?>

        WITA

        &nbsp; | &nbsp;

        Halaman
        <span class="page-number"></span>
    </div>
</body>

</html><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\reports\business-intelligence-pdf.blade.php ENDPATH**/ ?>