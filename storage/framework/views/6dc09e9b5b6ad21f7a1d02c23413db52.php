<?php
    $trend =
        $analysis['trend_analysis'] ?? [];

    $chart =
        $trend['chart'] ?? [];

    $forecast =
        $trend['forecast'] ?? [];

    $dataQuality =
        $trend['data_quality'] ?? [];

    $qualityStyle = match (
        $dataQuality['status'] ?? null
    ) {
        'good' => [
            'color' => '#059669',
            'background' =>
                'rgba(5, 150, 105, 0.10)',
            'border' =>
                'rgba(5, 150, 105, 0.25)',
        ],

        'limited' => [
            'color' => '#d97706',
            'background' =>
                'rgba(217, 119, 6, 0.10)',
            'border' =>
                'rgba(217, 119, 6, 0.25)',
        ],

        default => [
            'color' => '#e11d48',
            'background' =>
                'rgba(225, 29, 72, 0.10)',
            'border' =>
                'rgba(225, 29, 72, 0.25)',
        ],
    };
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($trend)): ?>
    <section>
        <div
            class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between"
        >
            <div>
                <p
                    class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                >
                    Statistical Intelligence
                </p>

                <h2
                    class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                >
                    Tren, Anomali, dan Proyeksi Pendapatan
                </h2>

                <p
                    class="mt-2 max-w-3xl text-sm leading-6 text-gray-500 dark:text-gray-400"
                >
                    Analisis menggunakan Moving Average,
                    Rolling Z-Score, dan Regresi Linear
                    berdasarkan data periode terpilih.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <span
                    class="rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-600 shadow-sm dark:border-white/10 dark:bg-gray-900 dark:text-gray-300"
                >
                    <?php echo e($trend[
                        'granularity_label'
                    ] ?? '-'); ?>

                </span>

                <span
                    class="rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-600 shadow-sm dark:border-white/10 dark:bg-gray-900 dark:text-gray-300"
                >
                    MA <?php echo e($trend[
                        'moving_average_window'
                    ] ?? 0); ?>

                </span>

                <span
                    class="rounded-full border px-3 py-1.5 text-xs font-bold"
                    style="
                        color: <?php echo e($qualityStyle['color']); ?>;
                        border-color: <?php echo e($qualityStyle['border']); ?>;
                        background-color: <?php echo e($qualityStyle['background']); ?>;
                    "
                >
                    <?php echo e($dataQuality['label']
                        ?? 'Belum Tersedia'); ?>

                </span>
            </div>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900"
        >
            <div
                class="border-b border-gray-100 p-5 dark:border-white/10"
            >
                <div
                    class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div>
                        <h3
                            class="font-black text-gray-950 dark:text-white"
                        >
                            Grafik Pendapatan
                        </h3>

                        <p
                            class="mt-1 text-xs text-gray-500"
                        >
                            <?php echo e($trend[
                                'total_points'
                            ] ?? 0); ?>

                            periode dianalisis,
                            <?php echo e($trend[
                                'non_zero_points'
                            ] ?? 0); ?>

                            periode memiliki transaksi.
                        </p>
                    </div>

                    <div
                        class="flex flex-wrap items-center gap-4 text-xs font-semibold text-gray-600 dark:text-gray-300"
                    >
                        <span
                            class="inline-flex items-center gap-2"
                        >
                            <span
                                class="h-0.5 w-6 bg-amber-700"
                            ></span>

                            Pendapatan
                        </span>

                        <span
                            class="inline-flex items-center gap-2"
                        >
                            <span
                                class="h-0.5 w-6 bg-blue-500"
                            ></span>

                            Moving Average
                        </span>

                        <span
                            class="inline-flex items-center gap-2"
                        >
                            <span
                                class="w-6 border-t-2 border-dashed border-violet-500"
                            ></span>

                            Proyeksi
                        </span>

                        <span
                            class="inline-flex items-center gap-2"
                        >
                            <span
                                class="h-3 w-3 rounded-full bg-rose-500"
                            ></span>

                            Anomali
                        </span>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <svg
                    viewBox="0 0 <?php echo e($chart['width'] ?? 1000); ?> <?php echo e($chart['height'] ?? 310); ?>"
                    class="min-w-[900px] w-full"
                    role="img"
                    aria-label="Grafik tren pendapatan"
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chart['horizontal_guides']
                            ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <line
                            x1="<?php echo e($chart[
                                'left_padding'
                            ]); ?>"
                            y1="<?php echo e($guide['y']); ?>"
                            x2="<?php echo e((
                                $chart['width']
                                ?? 1000
                            ) - (
                                $chart[
                                    'right_padding'
                                ]
                                ?? 25
                            )); ?>"
                            y2="<?php echo e($guide['y']); ?>"
                            stroke="currentColor"
                            stroke-opacity="0.08"
                            stroke-width="1"
                        />

                        <text
                            x="4"
                            y="<?php echo e($guide['y'] + 4); ?>"
                            font-size="11"
                            fill="currentColor"
                            fill-opacity="0.55"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                                $guide['value']
                                >= 1000000
                            ): ?>
                                <?php echo e(number_format(
                                    $guide['value']
                                        / 1000000,
                                    1,
                                    ',',
                                    '.'
                                )); ?> jt
                            <?php elseif(
                                $guide['value']
                                >= 1000
                            ): ?>
                                <?php echo e(number_format(
                                    $guide['value']
                                        / 1000,
                                    0,
                                    ',',
                                    '.'
                                )); ?> rb
                            <?php else: ?>
                                <?php echo e(number_format(
                                    $guide['value'],
                                    0,
                                    ',',
                                    '.'
                                )); ?>

                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </text>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                        ! empty(
                            $chart[
                                'forecast_start_x'
                            ]
                        )
                        && (
                            $forecast['available']
                            ?? false
                        )
                    ): ?>
                        <line
                            x1="<?php echo e($chart[
                                'forecast_start_x'
                            ]); ?>"
                            y1="<?php echo e($chart[
                                'top_padding'
                            ]); ?>"
                            x2="<?php echo e($chart[
                                'forecast_start_x'
                            ]); ?>"
                            y2="<?php echo e((
                                $chart[
                                    'top_padding'
                                ]
                                ?? 25
                            ) + (
                                $chart[
                                    'plot_height'
                                ]
                                ?? 235
                            )); ?>"
                            stroke="#8b5cf6"
                            stroke-opacity="0.35"
                            stroke-dasharray="5 5"
                        />

                        <text
                            x="<?php echo e($chart[
                                'forecast_start_x'
                            ] + 7); ?>"
                            y="18"
                            font-size="10"
                            fill="#8b5cf6"
                            font-weight="700"
                        >
                            AREA PROYEKSI
                        </text>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                        ! empty(
                            $chart[
                                'revenue_points'
                            ]
                        )
                    ): ?>
                        <polyline
                            points="<?php echo e($chart[
                                'revenue_points'
                            ]); ?>"
                            fill="none"
                            stroke="#92400e"
                            stroke-width="4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                        ! empty(
                            $chart[
                                'moving_average_points'
                            ]
                        )
                    ): ?>
                        <polyline
                            points="<?php echo e($chart[
                                'moving_average_points'
                            ]); ?>"
                            fill="none"
                            stroke="#3b82f6"
                            stroke-width="3"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                        ! empty(
                            $chart[
                                'forecast_points'
                            ]
                        )
                    ): ?>
                        <polyline
                            points="<?php echo e($chart[
                                'forecast_points'
                            ]); ?>"
                            fill="none"
                            stroke="#8b5cf6"
                            stroke-width="3"
                            stroke-dasharray="9 7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chart['anomalies']
                            ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anomaly): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <circle
                            cx="<?php echo e($anomaly['x']); ?>"
                            cy="<?php echo e($anomaly['y']); ?>"
                            r="7"
                            fill="<?php echo e($anomaly['type']
                                === 'increase'
                                    ? '#059669'
                                    : '#e11d48'); ?>"
                            stroke="#ffffff"
                            stroke-width="3"
                        >
                            <title>
                                <?php echo e($anomaly['label']); ?>

                                —
                                Rp <?php echo e(number_format(
                                    $anomaly['value'],
                                    0,
                                    ',',
                                    '.'
                                )); ?>

                                —
                                Z:
                                <?php echo e(number_format(
                                    $anomaly['z_score'],
                                    2,
                                    ',',
                                    '.'
                                )); ?>

                            </title>
                        </circle>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $chart['labels']
                            ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <text
                            x="<?php echo e($label['x']); ?>"
                            y="<?php echo e((
                                $chart['height']
                                ?? 310
                            ) - 15); ?>"
                            font-size="10"
                            text-anchor="middle"
                            fill="<?php echo e($label['type']
                                === 'forecast'
                                    ? '#8b5cf6'
                                    : 'currentColor'); ?>"
                            fill-opacity="<?php echo e($label['type']
                                === 'forecast'
                                    ? '1'
                                    : '0.55'); ?>"
                            font-weight="<?php echo e($label['type']
                                === 'forecast'
                                    ? '700'
                                    : '500'); ?>"
                        >
                            <?php echo e($label['label']); ?>

                        </text>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </svg>
            </div>
        </div>

        <div
            class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"
        >
            <article
                class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900"
            >
                <p
                    class="text-xs font-extrabold uppercase tracking-wider text-gray-500"
                >
                    Rata-rata Pendapatan
                </p>

                <p
                    class="mt-3 text-xl font-black text-gray-950 dark:text-white"
                >
                    Rp <?php echo e(number_format(
                        $trend[
                            'average_revenue'
                        ] ?? 0,
                        0,
                        ',',
                        '.'
                    )); ?>

                </p>

                <p
                    class="mt-2 text-xs text-gray-500"
                >
                    Rata-rata setiap
                    <?php echo e(strtolower(
                        $trend[
                            'granularity_label'
                        ] ?? 'periode'
                    )); ?>.
                </p>
            </article>

            <article
                class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900"
            >
                <p
                    class="text-xs font-extrabold uppercase tracking-wider text-gray-500"
                >
                    Z-Score Terbaru
                </p>

                <p
                    class="mt-3 text-xl font-black text-gray-950 dark:text-white"
                >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                        $trend[
                            'latest_z_score'
                        ] !== null
                    ): ?>
                        <?php echo e(number_format(
                            $trend[
                                'latest_z_score'
                            ],
                            2,
                            ',',
                            '.'
                        )); ?>

                    <?php else: ?>
                        -
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>

                <p
                    class="mt-2 text-xs text-gray-500"
                >
                    <?php echo e($trend[
                        'latest_status'
                    ] ?? 'Belum tersedia'); ?>

                </p>
            </article>

            <article
                class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900"
            >
                <p
                    class="text-xs font-extrabold uppercase tracking-wider text-gray-500"
                >
                    Anomali Terdeteksi
                </p>

                <p
                    class="mt-3 text-xl font-black text-gray-950 dark:text-white"
                >
                    <?php echo e(number_format(
                        $trend[
                            'anomaly_count'
                        ] ?? 0
                    )); ?>

                </p>

                <p
                    class="mt-2 text-xs text-gray-500"
                >
                    Periode dengan nilai
                    |Z| ≥ 2.
                </p>
            </article>

            <article
                class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900"
            >
                <p
                    class="text-xs font-extrabold uppercase tracking-wider text-gray-500"
                >
                    Proyeksi Periode Berikutnya
                </p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                    $forecast['available']
                    ?? false
                ): ?>
                    <p
                        class="mt-3 text-xl font-black text-gray-950 dark:text-white"
                    >
                        Rp <?php echo e(number_format(
                            $forecast[
                                'next_value'
                            ] ?? 0,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </p>

                    <p
                        class="mt-2 text-xs text-gray-500"
                    >
                        <?php echo e($forecast[
                            'direction'
                        ] ?? '-'); ?>

                        •
                        R²
                        <?php echo e(number_format(
                            $forecast[
                                'r_squared'
                            ] ?? 0,
                            2,
                            ',',
                            '.'
                        )); ?>

                    </p>
                <?php else: ?>
                    <p
                        class="mt-3 text-xl font-black text-gray-400"
                    >
                        Belum tersedia
                    </p>

                    <p
                        class="mt-2 text-xs text-gray-500"
                    >
                        Data historis belum mencukupi.
                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </article>
        </div>

        <div
            class="mt-4 rounded-2xl border p-5"
            style="
                border-color: <?php echo e($qualityStyle['border']); ?>;
                background-color: <?php echo e($qualityStyle['background']); ?>;
            "
        >
            <div class="flex items-start gap-3">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-circle-stack'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mt-0.5 h-5 w-5 shrink-0','style' => 'color: '.e($qualityStyle['color']).';']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>

                <div>
                    <p
                        class="font-black"
                        style="color: <?php echo e($qualityStyle['color']); ?>;"
                    >
                        <?php echo e($dataQuality['label']
                            ?? 'Kualitas Data'); ?>

                    </p>

                    <p
                        class="mt-1 text-sm leading-6 text-gray-700 dark:text-gray-200"
                    >
                        <?php echo e($dataQuality[
                            'description'
                        ] ?? '-'); ?>

                    </p>
                </div>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
            ! empty(
                $trend['anomalies']
            )
        ): ?>
            <div
                class="mt-5 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900"
            >
                <div
                    class="border-b border-gray-100 p-5 dark:border-white/10"
                >
                    <h3
                        class="font-black text-gray-950 dark:text-white"
                    >
                        Detail Anomali Pendapatan
                    </h3>

                    <p
                        class="mt-1 text-xs text-gray-500"
                    >
                        Data diurutkan berdasarkan nilai
                        penyimpangan terbesar.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead
                            class="bg-gray-50 dark:bg-white/5"
                        >
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Periode
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Pendapatan
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Moving Average
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Z-Score
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Kesimpulan
                                </th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-100 dark:divide-white/5"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $trend['anomalies']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $anomaly): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td
                                        class="px-4 py-3 font-bold text-gray-950 dark:text-white"
                                    >
                                        <?php echo e($anomaly[
                                            'label'
                                        ]); ?>

                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right font-bold"
                                    >
                                        Rp <?php echo e(number_format(
                                            $anomaly[
                                                'revenue'
                                            ],
                                            0,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right"
                                    >
                                        Rp <?php echo e(number_format(
                                            $anomaly[
                                                'moving_average'
                                            ] ?? 0,
                                            0,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>

                                    <td
                                        class="px-4 py-3 text-right font-black
                                            <?php echo e($anomaly[
                                                'z_score'
                                            ] > 0
                                                ? 'text-emerald-600'
                                                : 'text-rose-600'); ?>"
                                    >
                                        <?php echo e(number_format(
                                            $anomaly[
                                                'z_score'
                                            ],
                                            2,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>

                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold
                                                <?php echo e($anomaly[
                                                    'z_score'
                                                ] > 0
                                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300'
                                                    : 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300'); ?>"
                                        >
                                            <?php echo e($anomaly[
                                                'anomaly_status'
                                            ]); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <details
            class="mt-5 rounded-2xl border border-dashed border-gray-300 bg-white p-5 dark:border-white/15 dark:bg-gray-900"
        >
            <summary
                class="cursor-pointer font-black text-gray-950 dark:text-white"
            >
                Dasar Metode Analisis Statistik
            </summary>

            <div
                class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-3"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $trend['methodology']
                        ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article
                        class="rounded-xl border border-gray-200 p-4 dark:border-white/10"
                    >
                        <h4
                            class="font-black text-primary-700 dark:text-primary-300"
                        >
                            <?php echo e($method['name']); ?>

                        </h4>

                        <p
                            class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-300"
                        >
                            <?php echo e($method['purpose']); ?>

                        </p>

                        <div
                            class="mt-3 rounded-lg bg-gray-50 p-3 font-mono text-xs leading-5 text-gray-700 dark:bg-white/5 dark:text-gray-200"
                        >
                            <?php echo e($method['formula']); ?>

                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div
                class="mt-4 rounded-xl border border-violet-200 bg-violet-50 p-4 text-sm leading-6 text-violet-900 dark:border-violet-500/20 dark:bg-violet-500/10 dark:text-violet-100"
            >
                Proyeksi regresi linear merupakan estimasi
                berdasarkan pola historis. Nilai proyeksi tidak
                boleh dianggap sebagai hasil pendapatan yang pasti.
            </div>
        </details>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\filament\pages\partials\bi-trend-analysis.blade.php ENDPATH**/ ?>