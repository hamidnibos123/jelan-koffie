<?php if (isset($component)) { $__componentOriginalb525200bfa976483b4eaa0b7685c6e24 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-widgets::components.widget','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-widgets::widget'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
        <?php
            $insights = $this->getInsights();

            $styles = [
                'success' => [
                    'label' => 'Performa Baik',
                    'icon' => 'heroicon-o-arrow-trending-up',
                    'color' => '#10b981',
                    'soft' => 'rgba(16, 185, 129, 0.12)',
                    'border' => 'rgba(16, 185, 129, 0.35)',
                ],

                'warning' => [
                    'label' => 'Perlu Perhatian',
                    'icon' => 'heroicon-o-exclamation-triangle',
                    'color' => '#f59e0b',
                    'soft' => 'rgba(245, 158, 11, 0.12)',
                    'border' => 'rgba(245, 158, 11, 0.35)',
                ],

                'danger' => [
                    'label' => 'Peringatan',
                    'icon' => 'heroicon-o-arrow-trending-down',
                    'color' => '#f43f5e',
                    'soft' => 'rgba(244, 63, 94, 0.12)',
                    'border' => 'rgba(244, 63, 94, 0.35)',
                ],

                'info' => [
                    'label' => 'Informasi',
                    'icon' => 'heroicon-o-chart-bar-square',
                    'color' => '#3b82f6',
                    'soft' => 'rgba(59, 130, 246, 0.12)',
                    'border' => 'rgba(59, 130, 246, 0.35)',
                ],

                'closing_note' => [
                    'label' => 'Pesan Admin',
                    'icon' => 'heroicon-o-megaphone',
                    'color' => '#8b5cf6',
                    'soft' => 'rgba(139, 92, 246, 0.12)',
                    'border' => 'rgba(139, 92, 246, 0.35)',
                ],
            ];
        ?>

        <div class="space-y-6">

            
            <div
                class="relative overflow-hidden rounded-2xl border border-gray-200
                       bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div
                    class="absolute -right-12 -top-12 h-36 w-36 rounded-full
                           bg-primary-500/10 blur-3xl">
                </div>

                <div class="relative flex items-center gap-4">
                    <div
                        class="flex h-12 w-12 shrink-0 items-center justify-center
                               rounded-xl bg-primary-500/10 text-primary-600
                               dark:bg-primary-400/10 dark:text-primary-400">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-light-bulb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-7 w-7']); ?>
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
                        <h2 class="text-lg font-bold text-gray-950
                                   dark:text-white">
                            Business Insights
                        </h2>

                        <p class="mt-1 text-sm text-gray-500
                                   dark:text-gray-400">
                            Analisis otomatis berdasarkan data transaksi penjualan
                        </p>
                    </div>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($insights) > 0): ?>
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $insights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $type = $insight['type'] ?? 'info';
                            $style = $styles[$type] ?? $styles['info'];
                        ?>

                        <article
                            class="group relative overflow-hidden rounded-2xl
                                   border bg-white shadow-sm transition-all
                                   duration-300 hover:-translate-y-0.5
                                   hover:shadow-lg dark:bg-gray-900"
                            style="border-color: <?php echo e($style['border']); ?>;">
                            
                            <div class="absolute inset-y-0 left-0 w-1" style="background-color: <?php echo e($style['color']); ?>;">
                            </div>

                            <div class="p-5 pl-6">

                                
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center
                                                   justify-center rounded-xl"
                                            style="
                                                color: <?php echo e($style['color']); ?>;
                                                background-color: <?php echo e($style['soft']); ?>;
                                            ">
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

                                        <div class="min-w-0">
                                            <h3
                                                class="text-base font-bold leading-6
                                                       text-gray-950 dark:text-white">
                                                <?php echo e($insight['title']); ?>

                                            </h3>

                                            <span
                                                class="mt-2 inline-flex items-center
                                                       rounded-full px-2.5 py-1
                                                       text-xs font-semibold"
                                                style="
                                                    color: <?php echo e($style['color']); ?>;
                                                    background-color: <?php echo e($style['soft']); ?>;
                                                ">
                                                <?php echo e($style['label']); ?>

                                            </span>
                                        </div>
                                    </div>

                                    <div
                                        class="rounded-lg p-1.5 text-gray-400
                                               transition group-hover:bg-gray-100
                                               dark:group-hover:bg-white/5">
                                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-ellipsis-horizontal'); ?>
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
                                </div>

                                
                                <div
                                    class="mt-5 rounded-xl border border-gray-200
                                           bg-gray-50 p-4
                                           dark:border-white/10 dark:bg-white/5">
                                    <p
                                        class="text-sm font-medium leading-6
                                               text-gray-700 dark:text-gray-200">
                                        <?php echo e($insight['message']); ?>

                                    </p>
                                </div>

                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($insight['recommendation'])): ?>
                                    <div class="mt-4 flex items-start gap-3 rounded-xl p-4"
                                        style="background-color: <?php echo e($style['soft']); ?>;">
                                        <div class="mt-0.5 flex h-8 w-8 shrink-0
                                                   items-center justify-center
                                                   rounded-lg bg-white/70
                                                   dark:bg-black/20"
                                            style="color: <?php echo e($style['color']); ?>;">
                                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-light-bulb'); ?>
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

                                        <div>
                                            <p class="text-xs font-bold uppercase
                                                       tracking-wide"
                                                style="color: <?php echo e($style['color']); ?>;">
                                                Rekomendasi
                                            </p>

                                            <p
                                                class="mt-1 text-sm leading-5
                                                       text-gray-600
                                                       dark:text-gray-300">
                                                <?php echo e($insight['recommendation']); ?>

                                            </p>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php else: ?>
                
                <div
                    class="rounded-2xl border border-dashed border-gray-300
                           bg-gray-50 px-6 py-12 text-center
                           dark:border-white/10 dark:bg-white/5">
                    <div
                        class="mx-auto flex h-16 w-16 items-center
                               justify-center rounded-2xl bg-gray-200/70
                               text-gray-500 dark:bg-white/10
                               dark:text-gray-400">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-chart-bar-square'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-8 w-8']); ?>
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

                    <h3 class="mt-4 text-base font-bold text-gray-950
                               dark:text-white">
                        Belum Ada Business Insight
                    </h3>

                    <p
                        class="mx-auto mt-2 max-w-md text-sm leading-6
                               text-gray-500 dark:text-gray-400">
                        Insight akan muncul ketika data transaksi telah mencukupi
                        atau sistem menemukan perubahan penjualan yang signifikan.
                    </p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $attributes = $__attributesOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__attributesOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24)): ?>
<?php $component = $__componentOriginalb525200bfa976483b4eaa0b7685c6e24; ?>
<?php unset($__componentOriginalb525200bfa976483b4eaa0b7685c6e24); ?>
<?php endif; ?>
<?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\filament\widgets\business-insights.blade.php ENDPATH**/ ?>