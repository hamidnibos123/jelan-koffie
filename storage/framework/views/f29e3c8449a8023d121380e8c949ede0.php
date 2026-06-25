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
    <form wire:submit.prevent="showData">
        <?php echo e($this->form); ?>


        <div class="mt-6">
            <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'submit','wire:loading.attr' => 'disabled','wire:target' => 'showData','size' => 'lg','icon' => 'heroicon-o-magnifying-glass']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','wire:loading.attr' => 'disabled','wire:target' => 'showData','size' => 'lg','icon' => 'heroicon-o-magnifying-glass']); ?>
                <span
                    wire:loading.remove
                    wire:target="showData"
                >
                    Tampilkan Data
                </span>

                <span
                    wire:loading
                    wire:target="showData"
                >
                    Memuat Data...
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

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dataLoaded && $reportData): ?>
        <section
            class="overflow-hidden rounded-[1.6rem] border border-primary-100 bg-gradient-to-br from-primary-950 via-primary-900 to-primary-700 p-6 text-white shadow-xl"
        >
            <div
                class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between"
            >
                <div>
                    <p
                        class="text-xs font-bold uppercase tracking-[0.16em] text-primary-200"
                    >
                        Laporan Penjualan
                    </p>

                    <h2
                        class="mt-2 text-2xl font-extrabold tracking-tight"
                    >
                        <?php echo e(\Carbon\Carbon::parse(
                            $reportData['start_date']
                        )->format('d/m/Y')); ?>


                        sampai

                        <?php echo e(\Carbon\Carbon::parse(
                            $reportData['end_date']
                        )->format('d/m/Y')); ?>

                    </h2>

                    <p
                        class="mt-2 text-sm text-primary-100/75"
                    >
                        Kategori:
                        <?php echo e($this->categoryLabel(
                            $reportData['category']
                        )); ?>

                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <?php if (isset($component)) { $__componentOriginal6330f08526bbb3ce2a0da37da512a11f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6330f08526bbb3ce2a0da37da512a11f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'button','wire:click' => 'exportPdf','wire:loading.attr' => 'disabled','wire:target' => 'exportPdf','color' => 'danger','icon' => 'heroicon-o-document-text']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'exportPdf','wire:loading.attr' => 'disabled','wire:target' => 'exportPdf','color' => 'danger','icon' => 'heroicon-o-document-text']); ?>
                        <span
                            wire:loading.remove
                            wire:target="exportPdf"
                        >
                            Unduh PDF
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.button.index','data' => ['type' => 'button','wire:click' => 'exportExcel','wire:loading.attr' => 'disabled','wire:target' => 'exportExcel','color' => 'success','icon' => 'heroicon-o-document-arrow-down']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'button','wire:click' => 'exportExcel','wire:loading.attr' => 'disabled','wire:target' => 'exportExcel','color' => 'success','icon' => 'heroicon-o-document-arrow-down']); ?>
                        <span
                            wire:loading.remove
                            wire:target="exportExcel"
                        >
                            Unduh Excel
                        </span>

                        <span
                            wire:loading
                            wire:target="exportExcel"
                        >
                            Membuat Excel...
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
            </div>
        </section>

        
        <div
            class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"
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
                        $reportData['total_revenue'],
                        0,
                        ',',
                        '.'
                    )); ?>

                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Jumlah subtotal seluruh item terjual.
                </p>
            </div>

            <div
                class="stat-card-info rounded-2xl border p-6 shadow-sm"
            >
                <p class="text-sm font-semibold text-gray-600">
                    Total Transaksi
                </p>

                <p
                    class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
                >
                    <?php echo e(number_format(
                        $reportData[
                            'total_transactions'
                        ]
                    )); ?>

                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Dihitung berdasarkan jumlah nota unik.
                </p>
            </div>

            <div
                class="stat-card-warning rounded-2xl border p-6 shadow-sm"
            >
                <p class="text-sm font-semibold text-gray-600">
                    Total Item Terjual
                </p>

                <p
                    class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950"
                >
                    <?php echo e(number_format(
                        $reportData['total_items']
                    )); ?>

                </p>

                <p class="mt-2 text-xs text-gray-500">
                    Total kuantitas seluruh menu.
                </p>
            </div>

            <div
                class="rounded-2xl border border-violet-100 bg-violet-50 p-6 shadow-sm"
            >
                <p class="text-sm font-semibold text-violet-700">
                    Detail Menu
                </p>

                <p
                    class="mt-3 text-3xl font-extrabold tracking-tight text-violet-950"
                >
                    <?php echo e(number_format(
                        $reportData[
                            'total_detail_rows'
                        ]
                    )); ?>

                </p>

                <p class="mt-2 text-xs text-violet-700">
                    Jumlah baris menu dalam semua nota.
                </p>
            </div>
        </div>

        
        <?php if (isset($component)) { $__componentOriginalee08b1367eba38734199cf7829b1d1e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalee08b1367eba38734199cf7829b1d1e9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.section.index','data' => ['heading' => 'Preview Detail Penjualan','icon' => 'heroicon-o-table-cells']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::section'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Preview Detail Penjualan','icon' => 'heroicon-o-table-cells']); ?>
             <?php $__env->slot('description', null, []); ?> 
                Menampilkan maksimal 10 detail menu terbaru
                dari
                <?php echo e(number_format(
                    $reportData['total_detail_rows']
                )); ?>

                detail menu pada
                <?php echo e(number_format(
                    $reportData['total_transactions']
                )); ?>

                nota transaksi.
             <?php $__env->endSlot(); ?>

            <div
                class="overflow-x-auto rounded-xl border border-gray-100"
            >
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Nomor Nota
                            </th>

                            <th
                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Tanggal
                            </th>

                            <th
                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Menu
                            </th>

                            <th
                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Kategori
                            </th>

                            <th
                                class="px-4 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Qty
                            </th>

                            <th
                                class="px-4 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Harga Satuan
                            </th>

                            <th
                                class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Pembayaran
                            </th>

                            <th
                                class="px-4 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500"
                            >
                                Subtotal
                            </th>
                        </tr>
                    </thead>

                    <tbody
                        class="divide-y divide-gray-100 bg-white"
                    >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $reportData['sales']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

                            <tr
                                class="transition hover:bg-primary-50/40"
                            >
                                <td
                                    class="whitespace-nowrap px-4 py-3"
                                >
                                    <span
                                        class="font-mono text-xs font-bold text-primary-700"
                                    >
                                        <?php echo e($invoiceNumber); ?>

                                    </span>
                                </td>

                                <td
                                    class="whitespace-nowrap px-4 py-3"
                                >
                                    <div
                                        class="font-bold text-gray-900"
                                    >
                                        <?php echo e($sale
                                            ->transaction_date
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
                                        <?php echo e($sale
                                            ->transaction_date
                                            ->timezone(
                                                'Asia/Makassar'
                                            )
                                            ->format(
                                                'H:i'
                                            )); ?>

                                        WITA
                                    </div>
                                </td>

                                <td
                                    class="px-4 py-3 font-bold text-gray-900"
                                >
                                    <?php echo e($sale->menu?->name
                                        ?? 'Menu tidak tersedia'); ?>

                                </td>

                                <td class="px-4 py-3">
                                    <?php if (isset($component)) { $__componentOriginal986dce9114ddce94a270ab00ce6c273d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal986dce9114ddce94a270ab00ce6c273d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.badge','data' => ['color' => \App\Support\MenuCategories::color(
                                            $sale->menu?->category
                                        )]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\App\Support\MenuCategories::color(
                                            $sale->menu?->category
                                        ))]); ?>
                                        <?php echo e($sale->menu?->category
                                            ?? '-'); ?>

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
                                    class="px-4 py-3 text-right"
                                >
                                    <?php echo e(number_format(
                                        $sale->quantity
                                    )); ?>

                                </td>

                                <td
                                    class="whitespace-nowrap px-4 py-3 text-right"
                                >
                                    Rp <?php echo e(number_format(
                                        $unitPrice,
                                        0,
                                        ',',
                                        '.'
                                    )); ?>

                                </td>

                                <td class="px-4 py-3">
                                    <?php if (isset($component)) { $__componentOriginal986dce9114ddce94a270ab00ce6c273d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal986dce9114ddce94a270ab00ce6c273d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament::components.badge','data' => ['color' => 'info']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament::badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'info']); ?>
                                        <?php echo e($this
                                            ->paymentMethodLabel(
                                                $sale
                                                    ->payment_method
                                            )); ?>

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
                                    class="whitespace-nowrap px-4 py-3 text-right font-extrabold text-gray-950"
                                >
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
                                    colspan="8"
                                    class="px-4 py-10 text-center text-gray-500"
                                >
                                    Tidak ada data penjualan.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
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
            <div class="py-12 text-center">
                <div
                    class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-primary-50 text-primary-600"
                >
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

                <h3
                    class="mt-5 text-lg font-extrabold text-gray-950"
                >
                    Laporan belum ditampilkan
                </h3>

                <p
                    class="mx-auto mt-2 max-w-lg text-sm leading-6 text-gray-500"
                >
                    Pilih periode dan kategori menu,
                    kemudian klik Tampilkan Data.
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
<?php endif; ?><?php /**PATH C:\Users\LENOVO\Downloads\jelang-dashboard-refactored\jelang-dashboard-refactored\resources\views\filament\pages\reports.blade.php ENDPATH**/ ?>