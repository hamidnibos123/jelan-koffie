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
        $summary = $this->getTodaySummary();
        $canStartNew = $this->canStartNewDay();
        $lastClosing = $this->getLastClosing();
        $currentOperatingDay = $this->getCurrentOperatingDay();

        $closingPurchases = $canStartNew && $lastClosing
            ? $this->getPurchasesForClosing($lastClosing)
            : collect();
    ?>

    
    <section
        class="overflow-hidden rounded-[1.75rem] border border-primary-100 bg-gradient-to-br from-primary-950 via-primary-900 to-primary-700 p-6 text-white shadow-xl sm:p-8"
    >
        <div
            class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between"
        >
            <div>
                <p
                    class="text-xs font-bold uppercase tracking-[0.16em] text-primary-200"
                >
                    Operasional
                </p>

                <h2
                    class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl"
                >
                    <?php echo e($canStartNew
                        ? 'Kas telah ditutup'
                        : "Hari operasional #{$currentOperatingDay}"); ?>

                </h2>

                <p
                    class="mt-2 max-w-2xl text-sm leading-6 text-primary-100/80"
                >
                    <?php echo e($canStartNew
                        ? 'Unduh laporan terakhir atau mulai periode operasional baru.'
                        : 'Periksa penjualan, pembelian, dan arus kas sebelum mengunci periode.'); ?>

                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-2 text-sm font-bold backdrop-blur"
            >
                <span
                    class="h-2 w-2 rounded-full <?php echo e($canStartNew
                        ? 'bg-rose-300'
                        : 'bg-emerald-300'); ?>"
                ></span>

                <?php echo e($canStartNew
                    ? 'Kas ditutup'
                    : 'Kas aktif'); ?>

            </span>
        </div>
    </section>

    
    <div
        class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3"
    >
        
        <div
            class="stat-card-success rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Total Pendapatan
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp <?php echo e(number_format(
                    $summary['total_revenue'],
                    0,
                    ',',
                    '.'
                )); ?>

            </p>

            <p class="mt-2 text-xs text-gray-500">
                Seluruh penjualan lunas dari semua metode pembayaran.
            </p>
        </div>

        
        <div
            class="rounded-2xl border border-emerald-100 bg-emerald-50 p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-emerald-700">
                Pendapatan Tunai
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-emerald-950"
            >
                Rp <?php echo e(number_format(
                    $summary['cash_revenue'],
                    0,
                    ',',
                    '.'
                )); ?>

            </p>

            <p class="mt-2 text-xs text-emerald-700">
                Hanya penjualan dengan metode pembayaran tunai.
            </p>
        </div>

        
        <div
            class="stat-card-danger rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Total Pembelian
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp <?php echo e(number_format(
                    $summary['total_purchases'],
                    0,
                    ',',
                    '.'
                )); ?>

            </p>

            <p class="mt-2 text-xs text-gray-500">
                Seluruh pembelian lunas dari semua metode pembayaran.
            </p>
        </div>

        
        <div
            class="rounded-2xl border border-rose-100 bg-rose-50 p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-rose-700">
                Pembelian Tunai
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-rose-950"
            >
                Rp <?php echo e(number_format(
                    $summary['cash_purchases'],
                    0,
                    ',',
                    '.'
                )); ?>

            </p>

            <p class="mt-2 text-xs text-rose-700">
                Hanya pembelian yang dibayar menggunakan uang tunai.
            </p>
        </div>

        
        <div
            class="stat-card-info rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Selisih Pendapatan & Pembelian
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp <?php echo e(number_format(
                    $summary['revenue_purchase_difference'],
                    0,
                    ',',
                    '.'
                )); ?>

            </p>

            <p class="mt-2 text-xs text-gray-500">
                Total pendapatan dikurangi seluruh pembelian lunas.
            </p>
        </div>

        
        <div
            class="stat-card-warning rounded-2xl border p-6 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-600">
                Arus Kas Tunai
            </p>

            <p
                class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
            >
                Rp <?php echo e(number_format(
                    $summary['net_cash_flow'],
                    0,
                    ',',
                    '.'
                )); ?>

            </p>

            <p class="mt-2 text-xs text-gray-500">
                Pendapatan tunai dikurangi pembelian tunai.
            </p>
        </div>
    </div>

    
    <div
        class="grid grid-cols-1 gap-4 sm:grid-cols-3"
    >
        <div
            class="rounded-2xl border bg-white p-5 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-500">
                Transaksi Penjualan
            </p>

            <p class="mt-2 text-2xl font-extrabold text-gray-950">
                <?php echo e(number_format(
                    $summary['total_transactions']
                )); ?>

            </p>
        </div>

        <div
            class="rounded-2xl border bg-white p-5 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-500">
                Item Terjual
            </p>

            <p class="mt-2 text-2xl font-extrabold text-gray-950">
                <?php echo e(number_format(
                    $summary['total_items']
                )); ?>

            </p>
        </div>

        <div
            class="rounded-2xl border bg-white p-5 shadow-sm"
        >
            <p class="text-sm font-semibold text-gray-500">
                Catatan Pembelian
            </p>

            <p class="mt-2 text-2xl font-extrabold text-gray-950">
                <?php echo e(number_format(
                    $summary['total_purchase_records']
                )); ?>

            </p>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canStartNew && $lastClosing): ?>
        
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => ['heading' => 'Penutupan Terakhir','description' => 'Ringkasan hari operasional yang telah dikunci.','icon' => 'heroicon-o-lock-closed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Penutupan Terakhir','description' => 'Ringkasan hari operasional yang telah dikunci.','icon' => 'heroicon-o-lock-closed']); ?>
            
            <div
                class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
            >
                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Hari Operasional
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        #<?php echo e($lastClosing->operating_day); ?>

                    </p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Pendapatan
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        Rp <?php echo e(number_format(
                            $lastClosing->total_revenue,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Pembelian
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        Rp <?php echo e(number_format(
                            $lastClosing->total_purchases,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </p>
                </div>

                <div class="rounded-xl bg-gray-50 p-4">
                    <p
                        class="text-xs font-bold uppercase tracking-wider text-gray-500"
                    >
                        Arus Kas Tunai
                    </p>

                    <p
                        class="mt-2 text-lg font-extrabold text-gray-950"
                    >
                        Rp <?php echo e(number_format(
                            $lastClosing->net_cash_flow,
                            0,
                            ',',
                            '.'
                        )); ?>

                    </p>
                </div>
            </div>

            
            <div
                class="mt-6 border-t border-gray-100 pt-6"
            >
                <div
                    class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div>
                        <h3
                            class="text-base font-extrabold text-gray-950"
                        >
                            Rincian Pembelian Harian
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Pembelian lunas yang masuk pada hari
                            operasional
                            #<?php echo e($lastClosing->operating_day); ?>.
                        </p>
                    </div>

                    <?php if (isset($component)) { $__componentOriginal986dce9114ddce94a270ab00ce6c273d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal986dce9114ddce94a270ab00ce6c273d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.badge','data' => ['color' => 'danger']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'danger']); ?>
                        <?php echo e(number_format(
                            $closingPurchases->count()
                        )); ?>

                        pembelian
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal986dce9114ddce94a270ab00ce6c273d)): ?>
<?php $attributes = $__attributesOriginal986dce9114ddce94a270ab00ce6c273d; ?>
<?php unset($__attributesOriginal986dce9114ddce94a270ab00ce6c273d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal986dce9114ddce94a270ab00ce6c273d)): ?>
<?php $component = $__componentOriginal986dce9114ddce94a270ab00ce6c273d; ?>
<?php unset($__componentOriginal986dce9114ddce94a270ab00ce6c273d); ?>
<?php endif; ?>
                </div>

                <div
                    class="overflow-x-auto rounded-xl border border-gray-200"
                >
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="whitespace-nowrap px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Waktu
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Bahan/Barang
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Supplier
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Jumlah
                                </th>

                                <th
                                    class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Metode
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Harga Satuan
                                </th>

                                <th
                                    class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-gray-500"
                                >
                                    Total
                                </th>
                            </tr>
                        </thead>

                        <tbody
                            class="divide-y divide-gray-100 bg-white"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $closingPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr
                                    class="transition hover:bg-gray-50"
                                >
                                    <td
                                        class="whitespace-nowrap px-4 py-3"
                                    >
                                        <div
                                            class="font-bold text-gray-900"
                                        >
                                            <?php echo e($purchase
                                                ->purchase_date
                                                ->timezone(
                                                    'Asia/Makassar'
                                                )
                                                ->format(
                                                    'd/m/Y'
                                                )); ?>

                                        </div>

                                        <div
                                            class="text-xs text-gray-500"
                                        >
                                            <?php echo e($purchase
                                                ->purchase_date
                                                ->timezone(
                                                    'Asia/Makassar'
                                                )
                                                ->format(
                                                    'H:i'
                                                )); ?>

                                            WITA
                                        </div>
                                    </td>

                                    <td class="px-4 py-3">
                                        <div
                                            class="font-bold text-gray-900"
                                        >
                                            <?php echo e($purchase->item_name); ?>

                                        </div>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($purchase->notes): ?>
                                            <div
                                                class="mt-1 max-w-xs truncate text-xs text-gray-500"
                                                title="<?php echo e($purchase->notes); ?>"
                                            >
                                                <?php echo e($purchase->notes); ?>

                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </td>

                                    <td
                                        class="px-4 py-3 text-gray-700"
                                    >
                                        <?php echo e($purchase->supplier_name); ?>

                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right text-gray-700"
                                    >
                                        <?php echo e(rtrim(
                                            rtrim(
                                                number_format(
                                                    (float) $purchase->quantity,
                                                    2,
                                                    ',',
                                                    '.'
                                                ),
                                                '0'
                                            ),
                                            ','
                                        )); ?>


                                        <?php echo e($purchase->unit); ?>

                                    </td>

                                    <td class="px-4 py-3">
                                        <?php if (isset($component)) { $__componentOriginal986dce9114ddce94a270ab00ce6c273d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal986dce9114ddce94a270ab00ce6c273d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.badge','data' => ['color' => match ($purchase->payment_method) {
                                                'cash' => 'success',
                                                'qris' => 'info',
                                                'transfer' => 'primary',
                                                'debit', 'credit' => 'warning',
                                                'e-wallet' => 'info',
                                                default => 'gray',
                                            }]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(match ($purchase->payment_method) {
                                                'cash' => 'success',
                                                'qris' => 'info',
                                                'transfer' => 'primary',
                                                'debit', 'credit' => 'warning',
                                                'e-wallet' => 'info',
                                                default => 'gray',
                                            })]); ?>
                                            <?php echo e(match ($purchase->payment_method) {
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
                                                        $purchase->payment_method
                                                    )
                                                ),
                                            }); ?>

                                         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal986dce9114ddce94a270ab00ce6c273d)): ?>
<?php $attributes = $__attributesOriginal986dce9114ddce94a270ab00ce6c273d; ?>
<?php unset($__attributesOriginal986dce9114ddce94a270ab00ce6c273d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal986dce9114ddce94a270ab00ce6c273d)): ?>
<?php $component = $__componentOriginal986dce9114ddce94a270ab00ce6c273d; ?>
<?php unset($__componentOriginal986dce9114ddce94a270ab00ce6c273d); ?>
<?php endif; ?>
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right text-gray-700"
                                    >
                                        Rp <?php echo e(number_format(
                                            (float) $purchase->unit_price,
                                            0,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right font-extrabold text-gray-950"
                                    >
                                        Rp <?php echo e(number_format(
                                            (float) $purchase->total_price,
                                            0,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td
                                        colspan="7"
                                        class="px-4 py-10 text-center"
                                    >
                                        <div
                                            class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-gray-100 text-gray-400"
                                        >
                                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-shopping-bag'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-6 w-6']); ?>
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

                                        <p
                                            class="mt-3 font-bold text-gray-700"
                                        >
                                            Tidak ada pembelian
                                        </p>

                                        <p
                                            class="mt-1 text-sm text-gray-500"
                                        >
                                            Tidak terdapat pembelian
                                            lunas pada periode closing ini.
                                        </p>
                                    </td>
                                </tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($closingPurchases->isNotEmpty()): ?>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td
                                        colspan="6"
                                        class="px-4 py-3 text-right font-bold text-gray-700"
                                    >
                                        Total Pembelian
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right text-base font-extrabold text-rose-700"
                                    >
                                        Rp <?php echo e(number_format(
                                            (float) $closingPurchases->sum(
                                                'total_price'
                                            ),
                                            0,
                                            ',',
                                            '.'
                                        )); ?>

                                    </td>
                                </tr>
                            </tfoot>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </table>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastClosing->notes): ?>
                <div
                    class="mt-6 rounded-xl border border-amber-100 bg-amber-50 p-4"
                >
                    <div
                        class="flex items-start gap-3"
                    >
                        <div
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-amber-100 text-amber-700"
                        >
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('heroicon-o-chat-bubble-left-ellipsis'); ?>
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
                            <p
                                class="text-sm font-bold text-amber-900"
                            >
                                Catatan Closing
                            </p>

                            <p
                                class="mt-1 whitespace-pre-line text-sm leading-6 text-amber-800"
                            >
                                <?php echo e($lastClosing->notes); ?>

                            </p>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <div
                class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-6"
            >
                <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'button','wire:click' => 'downloadPdf','wire:loading.attr' => 'disabled','wire:target' => 'downloadPdf','color' => 'danger','icon' => 'heroicon-o-document-text']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'downloadPdf','wire:loading.attr' => 'disabled','wire:target' => 'downloadPdf','color' => 'danger','icon' => 'heroicon-o-document-text']); ?>
                    <span wire:loading.remove wire:target="downloadPdf">
                        Unduh PDF
                    </span>

                    <span wire:loading wire:target="downloadPdf">
                        Memproses PDF...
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'button','wire:click' => 'downloadExcel','wire:loading.attr' => 'disabled','wire:target' => 'downloadExcel','color' => 'success','icon' => 'heroicon-o-document-arrow-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'downloadExcel','wire:loading.attr' => 'disabled','wire:target' => 'downloadExcel','color' => 'success','icon' => 'heroicon-o-document-arrow-down']); ?>
                    <span wire:loading.remove wire:target="downloadExcel">
                        Unduh Excel
                    </span>

                    <span wire:loading wire:target="downloadExcel">
                        Memproses Excel...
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'button','wire:click' => 'startNewDay','wire:loading.attr' => 'disabled','wire:target' => 'startNewDay','color' => 'primary','icon' => 'heroicon-o-play']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'startNewDay','wire:loading.attr' => 'disabled','wire:target' => 'startNewDay','color' => 'primary','icon' => 'heroicon-o-play']); ?>
                    <span wire:loading.remove wire:target="startNewDay">
                        Mulai Hari #<?php echo e($currentOperatingDay); ?>

                    </span>

                    <span wire:loading wire:target="startNewDay">
                        Membuka Hari Baru...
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
        
        <form wire:submit="closeDay">
            <?php echo e($this->form); ?>


            <div
                class="mt-6 flex flex-col gap-3 rounded-2xl border border-rose-100 bg-rose-50 p-5 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <p class="font-bold text-rose-900">
                        Pastikan seluruh aktivitas sudah tercatat.
                    </p>

                    <p class="mt-1 text-sm text-rose-700">
                        Setelah closing, penjualan dan pembelian
                        pada periode ini tidak dapat diedit atau dihapus.
                    </p>
                </div>

                <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'submit','wire:loading.attr' => 'disabled','wire:target' => 'closeDay','color' => 'danger','icon' => 'heroicon-o-lock-closed','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','wire:loading.attr' => 'disabled','wire:target' => 'closeDay','color' => 'danger','icon' => 'heroicon-o-lock-closed','size' => 'lg']); ?>
                    <span wire:loading.remove wire:target="closeDay">
                        Tutup Kas Hari #<?php echo e($currentOperatingDay); ?>

                    </span>

                    <span wire:loading wire:target="closeDay">
                        Menutup Kas...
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
<?php endif; ?><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\filament\pages\daily-cash-closing.blade.php ENDPATH**/ ?>