<x-filament-panels::page>
    @php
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
    @endphp

    {{-- Hero --}}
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
                    <x-heroicon-o-sparkles
                        class="h-4 w-4"
                    />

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
                        {{ $period['label']
                            ?? 'Periode analisis' }}
                    </span>

                    <span
                        class="rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold"
                    >
                        {{ $period['comparison_mode']
                            ?? 'Perbandingan periode' }}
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
                    {{ $period['previous_label'] ?? '-' }}
                </p>

                <p
                    class="mt-2 text-xs leading-5 text-amber-50/70"
                >
                    {{ $period['comparison_note']
                        ?? 'Perbandingan dengan periode sebelumnya.' }}
                </p>

                @if ($period['is_month_to_date'] ?? false)
                    <span
                        class="mt-3 inline-flex rounded-full border border-emerald-300/30 bg-emerald-300/10 px-3 py-1.5 text-xs font-bold text-emerald-100"
                    >
                        Month-to-Date Aktif
                    </span>
                @endif
            </div>
        </div>
    </section>

    {{-- Filter --}}
    <form
        wire:submit.prevent="refreshAnalysis"
        class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-gray-900"
    >
        {{ $this->form }}

     <div
    class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end"
>
    <x-filament::button
        type="button"
        wire:click="exportPdf"
        wire:loading.attr="disabled"
        wire:target="exportPdf"
        color="gray"
        size="lg"
        icon="heroicon-o-document-arrow-down"
    >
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
    </x-filament::button>

    <x-filament::button
        type="submit"
        size="lg"
        icon="heroicon-o-arrow-path"
        wire:loading.attr="disabled"
        wire:target="refreshAnalysis"
    >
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
    </x-filament::button>
</div>
    </form>

    @if (! empty($analysis))
        {{-- Ringkasan Keputusan, Data Pendukung, dan Kesiapan Analisis --}}
        @include('filament.pages.partials.bi-presentation-summary')

        {{-- KPI --}}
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
                @foreach ($kpis as $kpi)
                    @php
                        $growth = $kpi['growth'];

                        $growthPositive =
                            $growth !== null
                            && $growth > 0;

                        $growthNegative =
                            $growth !== null
                            && $growth < 0;
                    @endphp

                    <article
                        class="relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg dark:border-white/10 dark:bg-gray-900"
                    >
                        <div
                            class="absolute inset-x-0 top-0 h-1"
                            style="background-color: {{ $kpi['color'] }};"
                        ></div>

                        <div
                            class="flex items-start justify-between gap-4"
                        >
                            <div class="min-w-0">
                                <p
                                    class="text-sm font-bold text-gray-500 dark:text-gray-400"
                                >
                                    {{ $kpi['label'] }}
                                </p>

                                <p
                                    class="mt-3 text-2xl font-black tracking-tight text-gray-950 dark:text-white"
                                >
                                    {{ $kpi['value'] }}
                                </p>
                            </div>

                            <div
                                class="grid h-11 w-11 shrink-0 place-items-center rounded-xl"
                                style="
                                    color: {{ $kpi['color'] }};
                                    background-color: {{ $kpi['soft_color'] }};
                                "
                            >
                                <x-dynamic-component
                                    :component="$kpi['icon']"
                                    class="h-6 w-6"
                                />
                            </div>
                        </div>

                        <div class="mt-4">
                            @if ($growth !== null)
                                <span
                                    class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-bold
                                        {{ $growthPositive
                                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300'
                                            : (
                                                $growthNegative
                                                    ? 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300'
                                                    : 'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-300'
                                            ) }}"
                                >
                                    @if ($growthPositive)
                                        <x-heroicon-m-arrow-up
                                            class="h-3.5 w-3.5"
                                        />
                                    @elseif ($growthNegative)
                                        <x-heroicon-m-arrow-down
                                            class="h-3.5 w-3.5"
                                        />
                                    @endif

                                    {{ $growth > 0 ? '+' : '' }}
                                    {{ number_format(
                                        $growth,
                                        1,
                                        ',',
                                        '.'
                                    ) }}%
                                </span>

                                <span
                                    class="ml-2 text-xs text-gray-500"
                                >
                                    dari periode sebelumnya
                                </span>
                            @elseif (
                                ! empty(
                                    $kpi['comparison']
                                )
                            )
                                <span
                                    class="text-xs font-semibold text-gray-600 dark:text-gray-300"
                                >
                                    {{ $kpi['comparison'] }}
                                </span>
                            @else
                                <span
                                    class="text-xs text-gray-500"
                                >
                                    Belum ada data pembanding
                                </span>
                            @endif
                        </div>

                        <p
                            class="mt-3 text-xs leading-5 text-gray-500 dark:text-gray-400"
                        >
                            {{ $kpi['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
@include('filament.pages.partials.bi-trend-analysis')
        {{-- Insights --}}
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
                @foreach ($insights as $insight)
                    @php
                        $style =
                            $insightStyles[
                                $insight['type']
                            ]
                            ?? $insightStyles['info'];
                    @endphp

                    <article
                        class="relative overflow-hidden rounded-2xl border bg-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-xl dark:bg-gray-900"
                        style="border-color: {{ $style['border'] }};"
                    >
                        <div
                            class="absolute inset-y-0 left-0 w-1.5"
                            style="background-color: {{ $style['color'] }};"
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
                                            color: {{ $style['color'] }};
                                            background-color: {{ $style['soft'] }};
                                        "
                                    >
                                        <x-dynamic-component
                                            :component="$style['icon']"
                                            class="h-6 w-6"
                                        />
                                    </div>

                                    <div>
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold"
                                            style="
                                                color: {{ $style['color'] }};
                                                background-color: {{ $style['soft'] }};
                                            "
                                        >
                                            {{ $style['label'] }}
                                        </span>

                                        <h3
                                            class="mt-2 text-lg font-black text-gray-950 dark:text-white"
                                        >
                                            {{ $insight['title'] }}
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
                                        style="color: {{ $style['color'] }};"
                                    >
                                        Temuan
                                    </p>

                                    <p
                                        class="mt-2 text-sm font-semibold leading-6 text-gray-800 dark:text-gray-100"
                                    >
                                        {{ $insight['finding'] }}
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
                                            {{ $insight['evidence'] }}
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
                                            {{ $insight['interpretation'] }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="rounded-xl p-4"
                                    style="background-color: {{ $style['soft'] }};"
                                >
                                    <div
                                        class="flex items-start gap-3"
                                    >
                                        <x-heroicon-o-light-bulb
                                            class="mt-0.5 h-5 w-5 shrink-0"
                                            style="color: {{ $style['color'] }};"
                                        />

                                        <div>
                                            <p
                                                class="text-xs font-extrabold uppercase tracking-[0.12em]"
                                                style="color: {{ $style['color'] }};"
                                            >
                                                Rekomendasi
                                            </p>

                                            <p
                                                class="mt-2 text-sm font-medium leading-6 text-gray-700 dark:text-gray-200"
                                            >
                                                {{ $insight['recommendation'] }}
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
                                            {{ $insight[
                                                'method'
                                            ]['name'] }}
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
                                            {{ $insight[
                                                'method'
                                            ]['formula'] }}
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
                                            style="color: {{ $style['color'] }};"
                                        >
                                            {{ $insight[
                                                'method'
                                            ]['result'] }}
                                        </p>
                                    </div>
                                </div>
                            </details>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Comparison --}}
        <x-filament::section
            heading="Perbandingan Periode"
            icon="heroicon-o-arrows-right-left"
        >
            <x-slot name="description">
                Membandingkan indikator periode yang
                dipilih dengan periode sebelumnya.
            </x-slot>

            @php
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
            @endphp

            <div class="space-y-6">
                @foreach (
                    $comparisonItems
                    as $comparison
                )
                    @php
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
                    @endphp

                    <div>
                        <div
                            class="mb-3 flex items-center justify-between gap-4"
                        >
                            <p
                                class="text-sm font-black text-gray-950 dark:text-white"
                            >
                                {{ $comparison['label'] }}
                            </p>

                            <div
                                class="text-right text-xs text-gray-500"
                            >
                                <span>
                                    Sebelumnya:
                                    {{ $comparison['currency']
                                        ? 'Rp '
                                        : '' }}
                                    {{ number_format(
                                        $comparison['previous'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}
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
                                        style="width: {{ $comparison['current'] > 0
                                            ? max(4, $currentWidth)
                                            : 0 }}%;"
                                    >
                                    </div>
                                </div>

                                <span
                                    class="w-32 shrink-0 text-right text-xs font-bold text-gray-800 dark:text-gray-100"
                                >
                                    {{ $comparison['currency']
                                        ? 'Rp '
                                        : '' }}
                                    {{ number_format(
                                        $comparison['current'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}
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
                                        style="width: {{ $comparison['previous'] > 0
                                            ? max(4, $previousWidth)
                                            : 0 }}%;"
                                    >
                                    </div>
                                </div>

                                <span
                                    class="w-32 shrink-0 text-right text-xs font-bold text-gray-600 dark:text-gray-300"
                                >
                                    {{ $comparison['currency']
                                        ? 'Rp '
                                        : '' }}
                                    {{ number_format(
                                        $comparison['previous'],
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-filament::section>

        {{-- Menu Performance --}}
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
                @foreach (
                    $matrixStyles
                    as $matrixName => $matrixStyle
                )
                    <div
                        class="rounded-2xl border p-5"
                        style="
                            border-color: {{ $matrixStyle['color'] }}33;
                            background-color: {{ $matrixStyle['soft'] }};
                        "
                    >
                        <div
                            class="flex items-center justify-between gap-3"
                        >
                            <h3
                                class="font-black"
                                style="color: {{ $matrixStyle['color'] }};"
                            >
                                {{ $matrixName }}
                            </h3>

                            <span
                                class="grid h-9 min-w-9 place-items-center rounded-full px-2 text-sm font-black"
                                style="
                                    color: {{ $matrixStyle['color'] }};
                                    background-color: rgba(255, 255, 255, 0.70);
                                "
                            >
                                {{ $matrixCounts[
                                    $matrixName
                                ] ?? 0 }}
                            </span>
                        </div>

                        <p
                            class="mt-3 text-xs leading-5 text-gray-600 dark:text-gray-300"
                        >
                            {{ $matrixStyle[
                                'description'
                            ] }}
                        </p>
                    </div>
                @endforeach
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
                            @forelse (
                                array_slice(
                                    $menuPerformance,
                                    0,
                                    12
                                )
                                as $menu
                            )
                                @php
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
                                @endphp

                                <tr
                                    class="transition hover:bg-amber-50/50 dark:hover:bg-white/5"
                                >
                                    <td
                                        class="px-4 py-3 font-black text-gray-950 dark:text-white"
                                    >
                                        {{ $menu['name'] }}
                                    </td>

                                    <td
                                        class="px-4 py-3 text-gray-600 dark:text-gray-300"
                                    >
                                        {{ $menu['category'] }}
                                    </td>

                                    <td
                                        class="px-4 py-3 text-right font-bold"
                                    >
                                        {{ number_format(
                                            $menu['quantity']
                                        ) }}
                                    </td>

                                    <td
                                        class="px-4 py-3 text-right"
                                    >
                                        {{ number_format(
                                            $menu[
                                                'transactions'
                                            ]
                                        ) }}
                                    </td>

                                    <td
                                        class="whitespace-nowrap px-4 py-3 text-right font-black"
                                    >
                                        Rp {{ number_format(
                                            $menu['revenue'],
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </td>

                                    <td
                                        class="px-4 py-3 text-right"
                                    >
                                        {{ number_format(
                                            $menu[
                                                'contribution'
                                            ],
                                            1,
                                            ',',
                                            '.'
                                        ) }}%
                                    </td>

                                    <td
                                        class="px-4 py-3 text-center"
                                    >
                                        <span
                                            class="inline-grid h-8 w-8 place-items-center rounded-full text-xs font-black text-white"
                                            style="background-color: {{ $abcColor }};"
                                        >
                                            {{ $menu['abc'] }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold"
                                            style="
                                                color: {{ $matrixStyle['color'] }};
                                                background-color: {{ $matrixStyle['soft'] }};
                                            "
                                        >
                                            {{ $menu['matrix'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="8"
                                        class="px-4 py-12 text-center text-gray-500"
                                    >
                                        Belum terdapat data menu
                                        pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Heatmap --}}
        <x-filament::section
            heading="Heatmap Hari dan Jam Transaksi"
            icon="heroicon-o-clock"
        >
            <x-slot name="description">
                Warna yang semakin gelap menunjukkan jumlah
                nota transaksi yang semakin tinggi.
            </x-slot>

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

                            @foreach (
                                $heatmap['hours']
                                as $hour
                            )
                                <th
                                    class="px-2 py-2 text-center font-black text-gray-500"
                                >
                                    {{ sprintf(
                                        '%02d',
                                        $hour
                                    ) }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @foreach (
                            $heatmap['days']
                            as $day
                        )
                            <tr>
                                <th
                                    class="sticky left-0 z-10 rounded-lg bg-white px-3 py-3 text-left font-black text-gray-800 dark:bg-gray-900 dark:text-white"
                                >
                                    {{ $day['name'] }}
                                </th>

                                @foreach (
                                    $day['cells']
                                    as $cell
                                )
                                    @php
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
                                    @endphp

                                    <td
                                        class="h-11 min-w-12 rounded-lg text-center font-black transition hover:scale-105"
                                        style="
                                            background-color: rgba(111, 78, 55, {{ $opacity }});
                                            color: {{ $textColor }};
                                        "
                                        title="{{ $day['name'] }} pukul {{ sprintf(
                                            '%02d:00',
                                            $cell['hour']
                                        ) }}: {{ $cell['count'] }} nota"
                                    >
                                        {{ $cell['count'] }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (
                ! empty($heatmap['peak'])
                && (
                    $heatmap['peak'][
                        'transactions'
                    ]
                    ?? 0
                ) > 0
            )
                <div
                    class="mt-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-100"
                >
                    <x-heroicon-o-fire
                        class="mt-0.5 h-5 w-5 shrink-0"
                    />

                    <p class="text-sm leading-6">
                        Jam puncak berada pada
                        <strong>
                            {{ $heatmap[
                                'peak'
                            ]['day_name'] }}
                            pukul
                            {{ sprintf(
                                '%02d:00',
                                $heatmap[
                                    'peak'
                                ]['hour']
                            ) }}
                        </strong>
                        dengan
                        <strong>
                            {{ $heatmap[
                                'peak'
                            ]['transactions'] }}
                            nota
                        </strong>.
                    </p>
                </div>
            @endif
        </x-filament::section>

        {{-- Methodology --}}
        <x-filament::section
            heading="Transparansi Metode Analisis"
            icon="heroicon-o-academic-cap"
        >
            <x-slot name="description">
                Bagian ini menjelaskan dasar perhitungan
                yang digunakan oleh sistem Business Intelligence.
            </x-slot>

            <div
                class="grid grid-cols-1 gap-4 md:grid-cols-2"
            >
                @foreach ($methods as $method)
                    <article
                        class="rounded-2xl border border-gray-200 p-5 dark:border-white/10"
                    >
                        <div
                            class="flex items-start gap-3"
                        >
                            <div
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-50 text-primary-700 dark:bg-primary-500/10 dark:text-primary-300"
                            >
                                <x-heroicon-o-beaker
                                    class="h-5 w-5"
                                />
                            </div>

                            <div>
                                <h3
                                    class="font-black text-gray-950 dark:text-white"
                                >
                                    {{ $method['name'] }}
                                </h3>

                                <p
                                    class="mt-2 text-sm leading-6 text-gray-600 dark:text-gray-300"
                                >
                                    {{ $method['purpose'] }}
                                </p>

                                <div
                                    class="mt-3 rounded-lg bg-gray-50 px-3 py-2 font-mono text-xs leading-5 text-gray-700 dark:bg-white/5 dark:text-gray-200"
                                >
                                    {{ $method['formula'] }}
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div
                class="mt-5 rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm leading-6 text-sky-900 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-100"
            >
                Hasil analisis merupakan pendukung keputusan,
                bukan pengganti keputusan Owner. Ambang perubahan
                dan aturan klasifikasi dapat disesuaikan berdasarkan
                validasi kebutuhan bisnis Jelang Koffie.
            </div>
        </x-filament::section>
    @else
        <x-filament::section>
            <div class="py-14 text-center">
                <x-heroicon-o-chart-bar-square
                    class="mx-auto h-12 w-12 text-gray-400"
                />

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
        </x-filament::section>
    @endif
</x-filament-panels::page>