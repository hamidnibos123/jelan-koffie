<?php
    $decisionSummary =
        $analysis['decision_summary'] ?? [];

    $supportingData =
        $analysis['supporting_data'] ?? [];

    $dataReadiness =
        $analysis['data_readiness'] ?? [];

    $toneStyles = [
        'success' => [
            'color' => '#059669',
            'background' => 'rgba(5, 150, 105, 0.10)',
            'border' => 'rgba(5, 150, 105, 0.25)',
        ],

        'danger' => [
            'color' => '#e11d48',
            'background' => 'rgba(225, 29, 72, 0.10)',
            'border' => 'rgba(225, 29, 72, 0.25)',
        ],

        'warning' => [
            'color' => '#d97706',
            'background' => 'rgba(217, 119, 6, 0.10)',
            'border' => 'rgba(217, 119, 6, 0.25)',
        ],

        'opportunity' => [
            'color' => '#7c3aed',
            'background' => 'rgba(124, 58, 237, 0.10)',
            'border' => 'rgba(124, 58, 237, 0.25)',
        ],

        'info' => [
            'color' => '#0284c7',
            'background' => 'rgba(2, 132, 199, 0.10)',
            'border' => 'rgba(2, 132, 199, 0.25)',
        ],

        'neutral' => [
            'color' => '#64748b',
            'background' => 'rgba(100, 116, 139, 0.10)',
            'border' => 'rgba(100, 116, 139, 0.25)',
        ],
    ];

    $readinessStyle = match (
        $dataReadiness['code'] ?? null
    ) {
        'good' => $toneStyles['success'],
        'limited' => $toneStyles['warning'],
        default => $toneStyles['danger'],
    };
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($decisionSummary)): ?>
    <section>
        <div
            class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between"
        >
            <div>
                <p
                    class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                >
                    Decision Summary
                </p>

                <h2
                    class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                >
                    Ringkasan Keputusan Owner
                </h2>

                <p
                    class="mt-2 max-w-3xl text-sm leading-6 text-gray-500 dark:text-gray-400"
                >
                    Ringkasan otomatis dari indikator bisnis,
                    insight, performa menu, dan pola waktu transaksi.
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-black"
                style="
                    color: <?php echo e($readinessStyle['color']); ?>;
                    border-color: <?php echo e($readinessStyle['border']); ?>;
                    background-color: <?php echo e($readinessStyle['background']); ?>;
                "
            >
                Kesiapan Analisis:
                <?php echo e($dataReadiness['score'] ?? 0); ?>%
            </span>
        </div>

        <div
            class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4"
        >
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $decisionSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $summary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $style =
                        $toneStyles[
                            $summary['tone'] ?? 'neutral'
                        ]
                        ?? $toneStyles['neutral'];

                    $isRecommendation =
                        $key === 'recommendation';
                ?>

                <article
                    class="rounded-2xl border p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg
                        <?php echo e($isRecommendation
                            ? 'md:col-span-2 xl:col-span-4'
                            : ''); ?>"
                    style="
                        border-color: <?php echo e($style['border']); ?>;
                        background-color: <?php echo e($style['background']); ?>;
                    "
                >
                    <div
                        class="flex items-start gap-4"
                    >
                        <div
                            class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/70 dark:bg-white/10"
                            style="color: <?php echo e($style['color']); ?>;"
                        >
                            <?php if (isset($component)) { $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes; } ?>
<?php $component = Illuminate\View\DynamicComponent::resolve(['component' => $summary['icon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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

                        <div class="min-w-0">
                            <p
                                class="text-xs font-extrabold uppercase tracking-[0.12em]"
                                style="color: <?php echo e($style['color']); ?>;"
                            >
                                <?php echo e($summary['label']); ?>

                            </p>

                            <h3
                                class="mt-2 font-black text-gray-950 dark:text-white
                                    <?php echo e($isRecommendation
                                        ? 'text-lg'
                                        : 'text-base'); ?>"
                            >
                                <?php echo e($summary['value']); ?>

                            </h3>

                            <p
                                class="mt-2 text-xs leading-5 text-gray-600 dark:text-gray-300"
                            >
                                <?php echo e($summary['description']); ?>

                            </p>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <section
        class="grid grid-cols-1 gap-5 xl:grid-cols-3"
    >
        <div class="xl:col-span-2">
            <div class="mb-4">
                <p
                    class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                >
                    Supporting Evidence
                </p>

                <h2
                    class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                >
                    Lihat Data Pendukung
                </h2>

                <p
                    class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-400"
                >
                    Buka setiap bagian untuk melihat sumber
                    angka, formula, dan hasil perhitungannya.
                </p>
            </div>

            <div class="space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $supportingData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $support): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <details
                        class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900"
                        <?php if($index === 0): ?> open <?php endif; ?>
                    >
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 p-5"
                        >
                            <div>
                                <h3
                                    class="font-black text-gray-950 dark:text-white"
                                >
                                    <?php echo e($support['title']); ?>

                                </h3>

                                <p
                                    class="mt-1 text-xs leading-5 text-gray-500"
                                >
                                    <?php echo e($support['description']); ?>

                                </p>
                            </div>

                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-chevron-down'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-5 w-5 shrink-0 text-gray-400 transition group-open:rotate-180']); ?>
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
                        </summary>

                        <div
                            class="border-t border-gray-100 p-5 dark:border-white/10"
                        >
                            <div
                                class="grid grid-cols-1 gap-3 sm:grid-cols-2"
                            >
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $support['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div
                                        class="rounded-xl border border-gray-200 p-4 dark:border-white/10"
                                    >
                                        <p
                                            class="text-xs font-bold uppercase tracking-wider text-gray-400"
                                        >
                                            <?php echo e($row['label']); ?>

                                        </p>

                                        <p
                                            class="mt-2 font-black text-gray-950 dark:text-white"
                                        >
                                            <?php echo e($row['value']); ?>

                                        </p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div
                                class="mt-4 rounded-xl bg-gray-50 p-4 dark:bg-white/5"
                            >
                                <p
                                    class="text-xs font-extrabold uppercase tracking-wider text-gray-400"
                                >
                                    Formula
                                </p>

                                <p
                                    class="mt-2 font-mono text-xs leading-6 text-gray-700 dark:text-gray-200"
                                >
                                    <?php echo e($support['formula']); ?>

                                </p>

                                <div
                                    class="mt-3 flex items-center justify-between gap-4 border-t border-gray-200 pt-3 dark:border-white/10"
                                >
                                    <span
                                        class="text-xs font-bold text-gray-500"
                                    >
                                        Hasil
                                    </span>

                                    <span
                                        class="font-black text-primary-700 dark:text-primary-300"
                                    >
                                        <?php echo e($support['result']); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                    </details>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div>
            <div class="mb-4">
                <p
                    class="text-xs font-extrabold uppercase tracking-[0.16em] text-primary-600"
                >
                    Data Readiness
                </p>

                <h2
                    class="mt-1 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                >
                    Kesiapan Metode
                </h2>
            </div>

            <article
                class="rounded-2xl border p-5 shadow-sm"
                style="
                    border-color: <?php echo e($readinessStyle['border']); ?>;
                    background-color: <?php echo e($readinessStyle['background']); ?>;
                "
            >
                <div
                    class="flex items-center justify-between gap-4"
                >
                    <div>
                        <p
                            class="text-sm font-black"
                            style="color: <?php echo e($readinessStyle['color']); ?>;"
                        >
                            <?php echo e($dataReadiness['label']
                                ?? 'Belum Tersedia'); ?>

                        </p>

                        <p
                            class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-300"
                        >
                            <?php echo e($dataReadiness['description']
                                ?? '-'); ?>

                        </p>
                    </div>

                    <div
                        class="grid h-16 w-16 shrink-0 place-items-center rounded-full border-4 bg-white text-lg font-black dark:bg-gray-900"
                        style="
                            color: <?php echo e($readinessStyle['color']); ?>;
                            border-color: <?php echo e($readinessStyle['color']); ?>;
                        "
                    >
                        <?php echo e($dataReadiness['score'] ?? 0); ?>%
                    </div>
                </div>

                <div
                    class="mt-5 h-2 overflow-hidden rounded-full bg-white/70 dark:bg-white/10"
                >
                    <div
                        class="h-full rounded-full transition-all"
                        style="
                            width: <?php echo e($dataReadiness['score'] ?? 0); ?>%;
                            background-color: <?php echo e($readinessStyle['color']); ?>;
                        "
                    ></div>
                </div>

                <div
                    class="mt-4 grid grid-cols-2 gap-3"
                >
                    <div
                        class="rounded-xl bg-white/70 p-3 text-center dark:bg-white/5"
                    >
                        <p
                            class="text-lg font-black text-gray-950 dark:text-white"
                        >
                            <?php echo e($dataReadiness[
                                'available_methods'
                            ] ?? 0); ?>

                            /
                            <?php echo e($dataReadiness[
                                'total_methods'
                            ] ?? 0); ?>

                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Metode tersedia
                        </p>
                    </div>

                    <div
                        class="rounded-xl bg-white/70 p-3 text-center dark:bg-white/5"
                    >
                        <p
                            class="text-lg font-black text-gray-950 dark:text-white"
                        >
                            <?php echo e($dataReadiness[
                                'non_zero_points'
                            ] ?? 0); ?>

                            /
                            <?php echo e($dataReadiness[
                                'total_points'
                            ] ?? 0); ?>

                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Periode aktif
                        </p>
                    </div>
                </div>
            </article>

            <div class="mt-4 space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $dataReadiness['methods']
                        ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article
                        class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900"
                    >
                        <div
                            class="flex items-start gap-3"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($method['available']): ?>
                                <div
                                    class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-300"
                                >
                                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-m-check'); ?>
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
                                </div>
                            <?php else: ?>
                                <div
                                    class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-300"
                                >
                                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-m-x-mark'); ?>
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
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div>
                                <h3
                                    class="text-sm font-black text-gray-950 dark:text-white"
                                >
                                    <?php echo e($method['name']); ?>

                                </h3>

                                <p
                                    class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-300"
                                >
                                    <?php echo e($method['status_text']); ?>

                                </p>

                                <p
                                    class="mt-2 text-[11px] leading-5 text-gray-400"
                                >
                                    Syarat:
                                    <?php echo e($method['requirement']); ?>

                                </p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\filament\pages\partials\bi-presentation-summary.blade.php ENDPATH**/ ?>