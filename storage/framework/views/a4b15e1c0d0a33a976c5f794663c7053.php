<?php if (isset($component)) { $__componentOriginal166a02a7c5ef5a9331faf66fa665c256 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.page.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php
        $period = $analysis['period'] ?? [];

        $kpis = $analysis['kpis'] ?? [];

        $currentMetrics =
            $analysis['current_metrics'] ?? [];

        $previousMetrics =
            $analysis['previous_metrics'] ?? [];

        $insights =
            $analysis['insights'] ?? [];

        $menuPerformance =
            $analysis['menu_performance'] ?? [];

        $matrixCounts =
            $analysis['menu_matrix_counts'] ?? [];

        $heatmap =
            $analysis['heatmap'] ?? [
                'hours' => [],
                'days' => [],
                'max' => 0,
                'peak' => [],
            ];

        $methods =
            $analysis['methods'] ?? [];

        $insightStyles = [
            'success' => [
                'label' => 'Performa Baik',
                'color' => '#059669',
                'soft' => 'rgba(5, 150, 105, 0.10)',
                'border' => 'rgba(5, 150, 105, 0.30)',
                'icon' => 'heroicon-o-arrow-trending-up',
            ],

            'opportunity' => [
                'label' => 'Peluang',
                'color' => '#7c3aed',
                'soft' => 'rgba(124, 58, 237, 0.10)',
                'border' => 'rgba(124, 58, 237, 0.30)',
                'icon' => 'heroicon-o-sparkles',
            ],

            'warning' => [
                'label' => 'Perlu Perhatian',
                'color' => '#d97706',
                'soft' => 'rgba(217, 119, 6, 0.10)',
                'border' => 'rgba(217, 119, 6, 0.30)',
                'icon' => 'heroicon-o-exclamation-triangle',
            ],

            'danger' => [
                'label' => 'Peringatan',
                'color' => '#e11d48',
                'soft' => 'rgba(225, 29, 72, 0.10)',
                'border' => 'rgba(225, 29, 72, 0.30)',
                'icon' => 'heroicon-o-arrow-trending-down',
            ],

            'closing_note' => [
                'label' => 'Catatan Admin',
                'color' => '#8b5cf6',
                'soft' => 'rgba(139, 92, 246, 0.10)',
                'border' => 'rgba(139, 92, 246, 0.30)',
                'icon' => 'heroicon-o-megaphone',
            ],

            'info' => [
                'label' => 'Informasi',
                'color' => '#0284c7',
                'soft' => 'rgba(2, 132, 199, 0.10)',
                'border' => 'rgba(2, 132, 199, 0.30)',
                'icon' => 'heroicon-o-information-circle',
            ],
        ];

        $matrixStyles = [
            'Bintang' => [
                'color' => '#059669',
                'soft' => 'rgba(5, 150, 105, 0.12)',
                'description' =>
                    'Jumlah terjual dan pendapatan sama-sama tinggi.',
            ],

            'Populer' => [
                'color' => '#0284c7',
                'soft' => 'rgba(2, 132, 199, 0.12)',
                'description' =>
                    'Jumlah terjual tinggi dengan kontribusi pendapatan lebih rendah.',
            ],

            'Potensial' => [
                'color' => '#7c3aed',
                'soft' => 'rgba(124, 58, 237, 0.12)',
                'description' =>
                    'Penjualan belum tinggi tetapi memberikan pendapatan yang baik.',
            ],

            'Kurang Diminati' => [
                'color' => '#e11d48',
                'soft' => 'rgba(225, 29, 72, 0.10)',
                'description' =>
                    'Jumlah terjual dan pendapatan berada di bawah median.',
            ],
        ];
    ?>

    
    <section
        class="relative overflow-hidden rounded-[2rem] border border-amber-900/20 bg-gradient-to-br from-[#25150d] via-[#523421] to-[#8a5c38] p-6 text-white shadow-2xl sm:p-8"
    >
        <div
            class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-amber-200/10 blur-3xl"
        ></div>

        <div
            class="absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-orange-500/10 blur-3xl"
        ></div>

        <div
            class="relative flex flex-col gap-7 xl:flex-row xl:items-end xl:justify-between"
        >
            <div class="max-w-3xl">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-amber-100"
                >
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-sparkles'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-4 w-4']); ?>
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

                    Decision Support System
                </div>

                <h1
                    class="mt-5 text-3xl font-black tracking-tight sm:text-4xl"
                >
                    Business Intelligence Center
                </h1>

                <p
                    class="mt-3 max-w-2xl text-sm leading-7 text-amber-50/80 sm:text-base"
                >
                    Analisis otomatis berbasis data untuk
                    membantu Owner memahami performa bisnis,
                    menemukan pola, dan menentukan tindakan
                    yang lebih tepat.
                </p>

                <div
                    class="mt-5 flex flex-wrap gap-2"
                >
                    <span
                        class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold"
                    >
                        <?php echo e($period['label']
                            ?? 'Periode analisis'); ?>

                    </span>

                    <span
                        class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold"
                    >
                        <?php echo e($period['comparison_mode']
                            ?? 'Perbandingan periode'); ?>

                    </span>

                    <span
                        class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold"
                    >
                        Pareto / ABC
                    </span>

                    <span
                        class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold"
                    >
                        Analisis pola waktu
                    </span>
                </div>
            </div>

            <div
                class="rounded-2xl border border-white/15 bg-black/15 p-4 backdrop-blur-sm"
            >
                <p
                    class="text-xs font-bold uppercase tracking-[0.14em] text-amber-200"
                >
                    Periode Dibandingkan
                </p>

                <p class="mt-2 text-sm font-bold">
                    <?php echo e($period['previous_label'] ?? '-'); ?>

                </p>

                <p
                    class="mt-2 text-xs leading-5 text-amber-50/70"
                >
                    <?php echo e($period['comparison_note']
                        ?? 'Perbandingan dengan periode sebelumnya.'); ?>

                </p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($period['is_month_to_date'] ?? false): ?>
                    <span
                        class="mt-3 inline-flex rounded-full border border-emerald-300/30 bg-emerald-300/10 px-3 py-1.5 text-xs font-bold text-emerald-100"
                    >
                        Month-to-Date Aktif
                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <form
        wire:submit.prevent="refreshAnalysis"
        class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900"
    >
        <?php echo e($this->form); ?>


     <div
    class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end"
>
    <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'button','wire:click' => 'exportPdf','wire:loading.attr' => 'disabled','wire:target' => 'exportPdf','color' => 'gray','size' => 'lg','icon' => 'heroicon-o-document-arrow-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'exportPdf','wire:loading.attr' => 'disabled','wire:target' => 'exportPdf','color' => 'gray','size' => 'lg','icon' => 'heroicon-o-document-arrow-down']); ?>
        <span
            wire:loading.remove
            wire:target="exportPdf"
        >
            Unduh Laporan BI
        </span>

        <span
            wire:loading
            wire:target="exportPdf"
        >
            Membuat PDF...
        </span>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6330f08526bbb3ce2a0da37da512a11f)): ?>
<?php $attributes = $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f; ?>
<?php unset($__attributesOriginal6330f08526bbb3ce2a0da37da512a11f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6330f08526bbb3ce2a0da37da512a11f)): ?>
<?php $component = $__componentOriginal6330f08526bbb3ce2a0da37da512a11f; ?>
<?php unset($__componentOriginal6330f08526bbb3ce2a0da37da512a11f); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'submit','size' => 'lg','icon' => 'heroicon-o-arrow-path','wire:loading.attr' => 'disabled','wire:target' => 'refreshAnalysis']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','size' => 'lg','icon' => 'heroicon-o-arrow-path','wire:loading.attr' => 'disabled','wire:target' => 'refreshAnalysis']); ?>
        <span
            wire:loading.remove
            wire:target="refreshAnalysis"
        >
            Proses Analisis
        </span>

        <span
            wire:loading
            wire:target="refreshAnalysis"
        >
            Menganalisis Data...
        </span>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6330f08526bbb3ce2a0da37da512a11f)): ?>
<?php $attributes = $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f; ?>
<?php unset($__attributesOriginal6330f08526bbb3ce2a0da37da512a11f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6330f08526bbb3ce2a0da37da512a11f)): ?>
<?php $component = $__componentOriginal6330f08526bbb3ce2a0da37da512a11f; ?>
<?php unset($__componentOriginal6330f08526bbb3ce2a0da37da512a11f); ?>
<?php endif; ?>
</div>
    </form>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($analysis)): ?>
        
        <?php echo $__env->make('filament.pages.partials.bi-presentation-summary', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <section>
            <div
                class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between"
            >
                <div>
                    <p
                        class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                    >
                        Executive Summary
                    </p>

                    <h2
                        class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                    >
                        Indikator Utama Bisnis
                    </h2>
                </div>

                <p
                    class="text-sm text-gray-500 dark:text-gray-400"
                >
                    Dibandingkan dengan periode sebelumnya
                </p>
            </div>

            <div
                class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $kpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kpi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $growth = $kpi['growth'];

                        $growthPositive =
                            $growth !== null
                            && $growth > 0;

                        $growthNegative =
                            $growth !== null
                            && $growth < 0;
                    ?>

                    <article
                        class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg dark:border-white/10 dark:bg-gray-900"
                    >
                        <div
                            class="absolute inset-x-0 top-0 h-1"
                            style="background-color: <?php echo e($kpi['color']); ?>;"
                        ></div>

                        <div
                            class="flex items-start justify-between gap-4"
                        >
                            <div class="min-w-0">
                                <p
                                    class="text-sm font-bold text-gray-500 dark:text-gray-400"
                                >
                                    <?php echo e($kpi['label']); ?>

                                </p>

                                <p
                                    class="mt-3 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                                >
                                    <?php echo e($kpi['value']); ?>

                                </p>
                            </div>

                            <div
                                class="grid h-11 w-11 shrink-0 place-items-center rounded-xl"
                                style="
                                    color: <?php echo e($kpi['color']); ?>;
                                    background-color: <?php echo e($kpi['soft_color']); ?>;
                                "
                            >
                                <?php if (isset($component)) { $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes; } ?>
<?php $component = Illuminate\View\DynamicComponent::resolve(['component' => $kpi['icon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\DynamicComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
                            </div>
                        </div>

                        <div class="mt-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($growth !== null): ?>
                                <span
                                    class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold
                                        <?php echo e($growthPositive
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300'
                                            : (
                                                $growthNegative
                                                    ? 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300'
                                                    : 'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-300'
                                            )); ?>"
                                >
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($growthPositive): ?>
                                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-m-arrow-up'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-3.5 w-3.5']); ?>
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
                                    <?php elseif($growthNegative): ?>
                                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-m-arrow-down'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-3.5 w-3.5']); ?>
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
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <?php echo e($growth > 0 ? '+' : ''); ?>

                                    <?php echo e(number_format(
                                        $growth,
                                        1,
                                        ',',
                                        '.'
                                    )); ?>%
                                </span>

                                <span
                                    class="ml-2 text-xs text-gray-500"
                                >
                                    dari periode sebelumnya
                                </span>
                            <?php elseif(
                                ! empty(
                                    $kpi['comparison']
                                )
                            ): ?>
                                <span
                                    class="text-xs font-semibold text-gray-600 dark:text-gray-300"
                                >
                                    <?php echo e($kpi['comparison']); ?>

                                </span>
                            <?php else: ?>
                                <span
                                    class="text-xs text-gray-500"
                                >
                                    Belum ada data pembanding
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <p
                            class="mt-3 text-xs leading-5 text-gray-500 dark:text-gray-400"
                        >
                            <?php echo e($kpi['description']); ?>

                        </p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>
<?php echo $__env->make('filament.pages.partials.bi-trend-analysis', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        
        <section>
            <div class="mb-4">
                <p
                    class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                >
                    Automated Insights
                </p>

                <h2
                    class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                >
                    Temuan dan Rekomendasi Keputusan
                </h2>

                <p
                    class="mt-2 max-w-3xl text-sm leading-6 text-gray-500 dark:text-gray-400"
                >
                    Setiap insight menampilkan temuan,
                    bukti data, interpretasi, rekomendasi,
                    serta dasar metode analisis.
                </p>
            </div>

            <div
                class="grid grid-cols-1 gap-5 xl:grid-cols-2"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $insights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $style =
                            $insightStyles[
                                $insight['type']
                            ]
                            ?? $insightStyles['info'];
                    ?>

                    <article
                        class="relative overflow-hidden rounded-2xl border bg-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-xl dark:bg-gray-900"
                        style="border-color: <?php echo e($style['border']); ?>;"
                    >
                        <div
                            class="absolute inset-y-0 left-0 w-1.5"
                            style="background-color: <?php echo e($style['color']); ?>;"
                        ></div>

                        <div class="p-5 pl-7">
                            <div
                                class="flex items-start justify-between gap-4"
                            >
                                <div
                                    class="flex min-w-0 items-start gap-3"
                                >
                                    <div
                                        class="grid h-11 w-11 shrink-0 place-items-center rounded-xl"
                                        style="
                                            color: <?php echo e($style['color']); ?>;
                                            background-color: <?php echo e($style['soft']); ?>;
                                        "
                                    >
                                        <?php if (isset($component)) { $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes; } ?>
<?php $component = Illuminate\View\DynamicComponent::resolve(['component' => $style['icon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\DynamicComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
                                    </div>

                                    <div>
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold"
                                            style="
                                                color: <?php echo e($style['color']); ?>;
                                                background-color: <?php echo e($style['soft']); ?>;
                                            "
                                        >
                                            <?php echo e($style['label']); ?>

                                        </span>

                                        <h3
                                            class="mt-2 text-lg font-black text-gray-950 dark:text-white"
                                        >
                                            <?php echo e($insight['title']); ?>

                                        </h3>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="mt-5 grid grid-cols-1 gap-3"
                            >
                                <div
                                    class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-white/10 dark:bg-white/5"
                                >
                                    <p
                                        class="text-xs font-extrabold uppercase tracking-[0.12em]"
                                        style="color: <?php echo e($style['color']); ?>;"
                                    >
                                        Temuan
                                    </p>

                                    <p
                                        class="mt-2 text-sm font-semibold leading-6 text-gray-800 dark:text-gray-100"
                                    >
                                        <?php echo e($insight['finding']); ?>

                                    </p>
                                </div>

                                <div
                                    class="grid grid-cols-1 gap-3 md:grid-cols-2"
                                >
                                    <div
                                        class="rounded-xl border border-gray-200 p-4 dark:border-white/10"
                                    >
                                        <p
                                            class="text-xs font-extrabold uppercase tracking-[0.12em] text-gray-500"
                                        >
                                            Bukti Data
                                        </p>

                                        <p
                                            class="mt-2 text-sm leading-6 text-gray-700 dark:text-gray-200"
                                        >
                                            <?php echo e($insight['evidence']); ?>

                                        </p>
                                    </div>

                                    <div
                                        class="rounded-xl border border-gray-200 p-4 dark:border-white/10"
                                    >
                                        <p
                                            class="text-xs font-extrabold uppercase tracking-[0.12em] text-gray-500"
                                        >
                                            Interpretasi
                                        </p>

                                        <p
                                            class="mt-2 text-sm leading-6 text-gray-700 dark:text-gray-200"
                                        >
                                            <?php echo e($insight['interpretation']); ?>

                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="rounded-xl p-4"
                                    style="background-color: <?php echo e($style['soft']); ?>;"
                                >
                                    <div
                                        class="flex items-start gap-3"
                                    >
                                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-light-bulb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mt-0.5 h-5 w-5 shrink-0','style' => 'color: '.e($style['color']).';']); ?>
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
                                                class="text-xs font-extrabold uppercase tracking-[0.12em]"
                                                style="color: <?php echo e($style['color']); ?>;"
                                            >
                                                Rekomendasi
                                            </p>

                                            <p
                                                class="mt-2 text-sm font-medium leading-6 text-gray-700 dark:text-gray-200"
                                            >
                                                <?php echo e($insight['recommendation']); ?>

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <details
                                class="mt-4 rounded-xl border border-dashed border-gray-300 p-4 dark:border-white/15"
                            >
                                <summary
                                    class="cursor-pointer text-sm font-bold text-gray-700 dark:text-gray-200"
                                >
                                    Lihat Dasar Analisis
                                </summary>

                                <div
                                    class="mt-4 grid grid-cols-1 gap-3 text-sm md:grid-cols-3"
                                >
                                    <div>
                                        <p
                                            class="text-xs font-bold uppercase text-gray-400"
                                        >
                                            Metode
                                        </p>

                                        <p
                                            class="mt-1 font-semibold text-gray-800 dark:text-gray-100"
                                        >
                                            <?php echo e($insight[
                                                'method'
                                            ]['name']); ?>

                                        </p>
                                    </div>

                                    <div>
                                        <p
                                            class="text-xs font-bold uppercase text-gray-400"
                                        >
                                            Formula
                                        </p>

                                        <p
                                            class="mt-1 leading-5 text-gray-700 dark:text-gray-200"
                                        >
                                            <?php echo e($insight[
                                                'method'
                                            ]['formula']); ?>

                                        </p>
                                    </div>

                                    <div>
                                        <p
                                            class="text-xs font-bold uppercase text-gray-400"
                                        >
                                            Hasil
                                        </p>

                                        <p
                                            class="mt-1 font-bold"
                                            style="color: <?php echo e($style['color']); ?>;"
                                        >
                                            <?php echo e($insight[
                                                'method'
                                            ]['result']); ?>

                                        </p>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </section>

        
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => ['heading' => 'Perbandingan Periode','icon' => 'heroicon-o-arrows-right-left']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Perbandingan Periode','icon' => 'heroicon-o-arrows-right-left']); ?>
             <?php $__env->slot('description', null, []); ?> 
                Membandingkan indikator periode yang
                dipilih dengan periode sebelumnya.
             <?php $__env->endSlot(); ?>

            <?php
                $comparisonItems = [
                    [
                        'label' => 'Pendapatan',
                        'current' =>
                            $currentMetrics['revenue']
                            ?? 0,
                        'previous' =>
                            $previousMetrics['revenue']
                            ?? 0,
                        'currency' => true,
                    ],

                    [
                        'label' => 'Jumlah Nota',
                        'current' =>
                            $currentMetrics[
                                'transactions'
                            ]
                            ?? 0,
                        'previous' =>
                            $previousMetrics[
                                'transactions'
                            ]
                            ?? 0,
                        'currency' => false,
                    ],

                    [
                        'label' => 'Item Terjual',
                        'current' =>
                            $currentMetrics['items']
                            ?? 0,
                        'previous' =>
                            $previousMetrics['items']
                            ?? 0,
                        'currency' => false,
                    ],

                    [
                        'label' => 'Pembelian',
                        'current' =>
                            $currentMetrics[
                                'purchases'
                            ]
                            ?? 0,
                        'previous' =>
                            $previousMetrics[
                                'purchases'
                            ]
                            ?? 0,
                        'currency' => true,
                    ],
                ];
            ?>

            <div class="space-y-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comparisonItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comparison): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $maximum = max(
                            $comparison['current'],
                            $comparison['previous'],
                            1
                        );

                        $currentWidth =
                            (
                                $comparison['current']
                                / $maximum
                            ) * 100;

                        $previousWidth =
                            (
                                $comparison['previous']
                                / $maximum
                            ) * 100;
                    ?>

                    <div>
                        <div
                            class="mb-3 flex items-center justify-between gap-4"
                        >
                            <p
                                class="text-sm font-black text-gray-950 dark:text-white"
                            >
                                <?php echo e($comparison['label']); ?>

                            </p>

                            <div
                                class="text-right text-xs text-gray-500"
                            >
                                <span>
                                    Sebelumnya:
                                    <?php echo e($comparison['currency']
                                        ? 'Rp '
                                        : ''); ?>

                                    <?php echo e(number_format(
                                        $comparison['previous'],
                                        0,
                                        ',',
                                        '.'
                                    )); ?>

                                </span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div
                                class="flex items-center gap-3"
                            >
                                <span
                                    class="w-20 shrink-0 text-xs font-bold text-gray-500"
                                >
                                    Saat ini
                                </span>

                                <div
                                    class="h-7 flex-1 overflow-hidden rounded-full bg-gray-100 dark:bg-white/5"
                                >
                                    <div
                                        class="flex h-full items-center justify-end rounded-full bg-gradient-to-r from-amber-700 to-amber-500 px-3 text-xs font-bold text-white"
                                        style="width: <?php echo e($comparison['current'] > 0
                                            ? max(4, $currentWidth)
                                            : 0); ?>%;"
                                    >
                                    </div>
                                </div>

                                <span
                                    class="w-32 shrink-0 text-right text-xs font-bold text-gray-800 dark:text-gray-100"
                                >
                                    <?php echo e($comparison['currency']
                                        ? 'Rp '
                                        : ''); ?>

                                    <?php echo e(number_format(
                                        $comparison['current'],
                                        0,
                                        ',',
                                        '.'
                                    )); ?>

                                </span>
                            </div>

                            <div
                                class="flex items-center gap-3"
                            >
                                <span
                                    class="w-20 shrink-0 text-xs font-bold text-gray-500"
                                >
                                    Sebelumnya
                                </span>

                                <div
                                    class="h-7 flex-1 overflow-hidden rounded-full bg-gray-100 dark:bg-white/5"
                                >
                                    <div
                                        class="h-full rounded-full bg-gray-400 dark:bg-gray-600"
                                        style="width: <?php echo e($comparison['previous'] > 0
                                            ? max(4, $previousWidth)
                                            : 0); ?>%;"
                                    >
                                    </div>
                                </div>

                                <span
                                    class="w-32 shrink-0 text-right text-xs font-bold text-gray-600 dark:text-gray-300"
                                >
                                    <?php echo e($comparison['currency']
                                        ? 'Rp '
                                        : ''); ?>

                                    <?php echo e(number_format(
                                        $comparison['previous'],
                                        0,
                                        ',',
                                        '.'
                                    )); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>

        
        <section>
            <div class="mb-4">
                <p
                    class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                >
                    Menu Intelligence
                </p>

                <h2
                    class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                >
                    Matriks dan Pareto Performa Menu
                </h2>
            </div>

            <div
                class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $matrixStyles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $matrixName => $matrixStyle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div
                        class="rounded-2xl border p-5"
                        style="
                            border-color: <?php echo e($matrixStyle['color']); ?>33;
                            background-color: <?php echo e($matrixStyle['soft']); ?>;
                        "
                    >
                        <div
                            class="flex items-center justify-between gap-3"
                        >
                            <h3
                                class="font-black"
                                style="color: <?php echo e($matrixStyle['color']); ?>;"
                            >
                                <?php echo e($matrixName); ?>

                            </h3>

                            <span
                                class="grid h-9 min-w-9 place-items-center rounded-full px-2 text-sm font-black"
                                style="
                                    color: <?php echo e($matrixStyle['color']); ?>;
                                    background-color: rgba(255, 255, 255, 0.70);
                                "
                            >
                                <?php echo e($matrixCounts[
                                    $matrixName
                                ] ?? 0); ?>

                            </span>
                        </div>

                        <p
                            class="mt-3 text-xs leading-5 text-gray-600 dark:text-gray-300"
                        >
                            <?php echo e($matrixStyle[
                                'description'
                            ]); ?>

                        </p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div
                class="mt-5 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900"
            >
                <div
                    class="overflow-x-auto"
                >
                    <table class="min-w-full text-sm">
                        <thead
                            class="bg-gray-50 dark:bg-white/5"
                        >
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Menu
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Kategori
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Item
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Nota
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Pendapatan
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Kontribusi
                                </th>

                                <th
                                    class="px-4 py-3 text-center text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    ABC
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-black uppercase tracking-wider text-gray-500"
                                >
                                    Performa
                                </th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-100 dark:divide-white/5"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = array_slice(
                                    $menuPerformance,
                                    0,
                                    12
                                ); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $matrixStyle =
                                        $matrixStyles[
                                            $menu['matrix']
                                        ]
                                        ?? $matrixStyles[
                                            'Kurang Diminati'
                                        ];

                                    $abcColor = match (
                                        $menu['abc']
                                    ) {
                                        'A' => '#059669',
                                        'B' => '#d97706',
                                        default => '#64748b',
                                    };
                                ?>

                                <tr
                                    class="transition hover:bg-amber-50/50 dark:hover:bg-white/5"
                                >
                                    <td
                                        class="px-4 py-3 font-black text-gray-950 dark:text-white"
                                    >
                                        <?php echo e($menu['name']); ?>

                                    </td>

                                    <td
                                        class="px-4 py-3 text-gray-600 dark:text-gray-300"
                                    >
                                        <?php echo e($menu['category']); ?>

                                    </td>

                                    <td
                                        class="px-4 py-3 text-right font-bold"
                                    >
                                        <?php echo e(number_format(
                                            $menu['quantity']
                                        )); ?>

                                    </td>

                                    <td
                                        class="px-4 py-3 text-right"
                                    >
                                        <?php echo e(number_format(
                                            $menu[
                                                'transactions'
                                            ]
                                        )); ?>

                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right font-black"
                                    >
                                        Rp <?php echo e(number_format(
                                            $menu['revenue'],
                                            0,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>

                                    <td
                                        class="px-4 py-3 text-right"
                                    >
                                        <?php echo e(number_format(
                                            $menu[
                                                'contribution'
                                            ],
                                            1,
                                            ',',
                                            '.'
                                        )); ?>%
                                    </td>

                                    <td
                                        class="px-4 py-3 text-center"
                                    >
                                        <span
                                            class="inline-grid h-8 w-8 place-items-center rounded-full text-xs font-black text-white"
                                            style="background-color: <?php echo e($abcColor); ?>;"
                                        >
                                            <?php echo e($menu['abc']); ?>

                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold"
                                            style="
                                                color: <?php echo e($matrixStyle['color']); ?>;
                                                background-color: <?php echo e($matrixStyle['soft']); ?>;
                                            "
                                        >
                                            <?php echo e($menu['matrix']); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td
                                        colspan="8"
                                        class="px-4 py-12 text-center text-gray-500"
                                    >
                                        Belum terdapat data menu
                                        pada periode ini.
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => ['heading' => 'Heatmap Hari dan Jam Transaksi','icon' => 'heroicon-o-clock']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Heatmap Hari dan Jam Transaksi','icon' => 'heroicon-o-clock']); ?>
             <?php $__env->slot('description', null, []); ?> 
                Warna yang semakin gelap menunjukkan jumlah
                nota transaksi yang semakin tinggi.
             <?php $__env->endSlot(); ?>

            <div class="overflow-x-auto">
                <table
                    class="min-w-[1100px] border-separate border-spacing-1 text-xs"
                >
                    <thead>
                        <tr>
                            <th
                                class="sticky left-0 z-10 rounded-lg bg-white px-3 py-2 text-left font-black text-gray-500 dark:bg-gray-900"
                            >
                                Hari
                            </th>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heatmap['hours']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th
                                    class="px-2 py-2 text-center font-black text-gray-500"
                                >
                                    <?php echo e(sprintf(
                                        '%02d',
                                        $hour
                                    )); ?>

                                </th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $heatmap['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <th
                                    class="sticky left-0 z-10 rounded-lg bg-white px-3 py-3 text-left font-black text-gray-800 dark:bg-gray-900 dark:text-white"
                                >
                                    <?php echo e($day['name']); ?>

                                </th>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $day['cells']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $ratio =
                                            $heatmap['max'] > 0
                                                ? (
                                                    $cell['count']
                                                    / $heatmap['max']
                                                )
                                                : 0;

                                        $opacity =
                                            $cell['count'] > 0
                                                ? 0.15
                                                    + (
                                                        $ratio
                                                        * 0.80
                                                    )
                                                : 0.04;

                                        $textColor =
                                            $ratio >= 0.55
                                                ? '#ffffff'
                                                : '#4b3425';
                                    ?>

                                    <td
                                        class="h-11 min-w-12 rounded-lg text-center font-black transition hover:scale-105"
                                        style="
                                            background-color: rgba(111, 78, 55, <?php echo e($opacity); ?>);
                                            color: <?php echo e($textColor); ?>;
                                        "
                                        title="<?php echo e($day['name']); ?> pukul <?php echo e(sprintf(
                                            '%02d:00',
                                            $cell['hour']
                                        )); ?>: <?php echo e($cell['count']); ?> nota"
                                    >
                                        <?php echo e($cell['count']); ?>

                                    </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(
                ! empty($heatmap['peak'])
                && (
                    $heatmap['peak'][
                        'transactions'
                    ]
                    ?? 0
                ) > 0
            ): ?>
                <div
                    class="mt-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-100"
                >
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-fire'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mt-0.5 h-5 w-5 shrink-0']); ?>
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

                    <p class="text-sm leading-6">
                        Jam puncak berada pada
                        <strong>
                            <?php echo e($heatmap[
                                'peak'
                            ]['day_name']); ?>

                            pukul
                            <?php echo e(sprintf(
                                '%02d:00',
                                $heatmap[
                                    'peak'
                                ]['hour']
                            )); ?>

                        </strong>
                        dengan
                        <strong>
                            <?php echo e($heatmap[
                                'peak'
                            ]['transactions']); ?>

                            nota
                        </strong>.
                    </p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>

        
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => ['heading' => 'Transparansi Metode Analisis','icon' => 'heroicon-o-academic-cap']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Transparansi Metode Analisis','icon' => 'heroicon-o-academic-cap']); ?>
             <?php $__env->slot('description', null, []); ?> 
                Bagian ini menjelaskan dasar perhitungan
                yang digunakan oleh sistem Business Intelligence.
             <?php $__env->endSlot(); ?>

            <div
                class="grid grid-cols-1 gap-4 md:grid-cols-2"
            >
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article
                        class="rounded-2xl border border-gray-200 p-5 dark:border-white/10"
                    >
                        <div
                            class="flex items-start gap-3"
                        >
                            <div
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary-700 dark:bg-primary-500/10 dark:text-primary-300"
                            >
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-beaker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-5 w-5']); ?>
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
                            </div>

                            <div>
                                <h3
                                    class="font-black text-gray-950 dark:text-white"
                                >
                                    <?php echo e($method['name']); ?>

                                </h3>

                                <p
                                    class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-300"
                                >
                                    <?php echo e($method['purpose']); ?>

                                </p>

                                <div
                                    class="mt-3 rounded-lg bg-gray-50 px-3 py-2 font-mono text-xs leading-5 text-gray-700 dark:bg-white/5 dark:text-gray-200"
                                >
                                    <?php echo e($method['formula']); ?>

                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div
                class="mt-5 rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-100"
            >
                Hasil analisis merupakan pendukung keputusan,
                bukan pengganti keputusan Owner. Ambang perubahan
                dan aturan klasifikasi dapat disesuaikan berdasarkan
                validasi kebutuhan bisnis Jelang Koffie.
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
            <div class="py-14 text-center">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-chart-bar-square'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mx-auto h-12 w-12 text-gray-400']); ?>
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

                <h3
                    class="mt-4 text-lg font-black text-gray-950 dark:text-white"
                >
                    Analisis belum tersedia
                </h3>

                <p
                    class="mt-2 text-sm text-gray-500"
                >
                    Pilih periode lalu tekan Proses Analisis.
                </p>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $attributes = $__attributesOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__attributesOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalee08b1367eba38734199cf7829b1d1e9)): ?>
<?php $component = $__componentOriginalee08b1367eba38734199cf7829b1d1e9; ?>
<?php unset($__componentOriginalee08b1367eba38734199cf7829b1d1e9); ?>
<?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $attributes = $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $component = $__componentOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views/filament/pages/business-intelligence.blade.php ENDPATH**/ ?>