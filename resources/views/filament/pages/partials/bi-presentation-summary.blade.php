@php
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
@endphp

@if (! empty($decisionSummary))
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
                    color: {{ $readinessStyle['color'] }};
                    border-color: {{ $readinessStyle['border'] }};
                    background-color: {{ $readinessStyle['background'] }};
                "
            >
                Kesiapan Analisis:
                {{ $dataReadiness['score'] ?? 0 }}%
            </span>
        </div>

        <div
            class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4"
        >
            @foreach ($decisionSummary as $key => $summary)
                @php
                    $style =
                        $toneStyles[
                            $summary['tone'] ?? 'neutral'
                        ]
                        ?? $toneStyles['neutral'];

                    $isRecommendation =
                        $key === 'recommendation';
                @endphp

                <article
                    class="rounded-2xl border p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg
                        {{ $isRecommendation
                            ? 'md:col-span-2 xl:col-span-4'
                            : '' }}"
                    style="
                        border-color: {{ $style['border'] }};
                        background-color: {{ $style['background'] }};
                    "
                >
                    <div
                        class="flex items-start gap-4"
                    >
                        <div
                            class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white/70 dark:bg-white/10"
                            style="color: {{ $style['color'] }};"
                        >
                            <x-dynamic-component
                                :component="$summary['icon']"
                                class="h-6 w-6"
                            />
                        </div>

                        <div class="min-w-0">
                            <p
                                class="text-xs font-extrabold uppercase tracking-[0.12em]"
                                style="color: {{ $style['color'] }};"
                            >
                                {{ $summary['label'] }}
                            </p>

                            <h3
                                class="mt-2 font-black text-gray-950 dark:text-white
                                    {{ $isRecommendation
                                        ? 'text-lg'
                                        : 'text-base' }}"
                            >
                                {{ $summary['value'] }}
                            </h3>

                            <p
                                class="mt-2 text-xs leading-5 text-gray-600 dark:text-gray-300"
                            >
                                {{ $summary['description'] }}
                            </p>
                        </div>
                    </div>
                </article>
            @endforeach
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
                @foreach ($supportingData as $index => $support)
                    <details
                        class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900"
                        @if ($index === 0) open @endif
                    >
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 p-5"
                        >
                            <div>
                                <h3
                                    class="font-black text-gray-950 dark:text-white"
                                >
                                    {{ $support['title'] }}
                                </h3>

                                <p
                                    class="mt-1 text-xs leading-5 text-gray-500"
                                >
                                    {{ $support['description'] }}
                                </p>
                            </div>

                            <x-heroicon-o-chevron-down
                                class="h-5 w-5 shrink-0 text-gray-400 transition group-open:rotate-180"
                            />
                        </summary>

                        <div
                            class="border-t border-gray-100 p-5 dark:border-white/10"
                        >
                            <div
                                class="grid grid-cols-1 gap-3 sm:grid-cols-2"
                            >
                                @foreach ($support['rows'] as $row)
                                    <div
                                        class="rounded-xl border border-gray-200 p-4 dark:border-white/10"
                                    >
                                        <p
                                            class="text-xs font-bold uppercase tracking-wider text-gray-400"
                                        >
                                            {{ $row['label'] }}
                                        </p>

                                        <p
                                            class="mt-2 font-black text-gray-950 dark:text-white"
                                        >
                                            {{ $row['value'] }}
                                        </p>
                                    </div>
                                @endforeach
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
                                    {{ $support['formula'] }}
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
                                        {{ $support['result'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </details>
                @endforeach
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
                    border-color: {{ $readinessStyle['border'] }};
                    background-color: {{ $readinessStyle['background'] }};
                "
            >
                <div
                    class="flex items-center justify-between gap-4"
                >
                    <div>
                        <p
                            class="text-sm font-black"
                            style="color: {{ $readinessStyle['color'] }};"
                        >
                            {{ $dataReadiness['label']
                                ?? 'Belum Tersedia' }}
                        </p>

                        <p
                            class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-300"
                        >
                            {{ $dataReadiness['description']
                                ?? '-' }}
                        </p>
                    </div>

                    <div
                        class="grid h-16 w-16 shrink-0 place-items-center rounded-full border-4 bg-white text-lg font-black dark:bg-gray-900"
                        style="
                            color: {{ $readinessStyle['color'] }};
                            border-color: {{ $readinessStyle['color'] }};
                        "
                    >
                        {{ $dataReadiness['score'] ?? 0 }}%
                    </div>
                </div>

                <div
                    class="mt-5 h-2 overflow-hidden rounded-full bg-white/70 dark:bg-white/10"
                >
                    <div
                        class="h-full rounded-full transition-all"
                        style="
                            width: {{ $dataReadiness['score'] ?? 0 }}%;
                            background-color: {{ $readinessStyle['color'] }};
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
                            {{ $dataReadiness[
                                'available_methods'
                            ] ?? 0 }}
                            /
                            {{ $dataReadiness[
                                'total_methods'
                            ] ?? 0 }}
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
                            {{ $dataReadiness[
                                'non_zero_points'
                            ] ?? 0 }}
                            /
                            {{ $dataReadiness[
                                'total_points'
                            ] ?? 0 }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Periode aktif
                        </p>
                    </div>
                </div>
            </article>

            <div class="mt-4 space-y-3">
                @foreach (
                    $dataReadiness['methods']
                        ?? []
                    as $method
                )
                    <article
                        class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900"
                    >
                        <div
                            class="flex items-start gap-3"
                        >
                            @if ($method['available'])
                                <div
                                    class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-300"
                                >
                                    <x-heroicon-m-check
                                        class="h-4 w-4"
                                    />
                                </div>
                            @else
                                <div
                                    class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-300"
                                >
                                    <x-heroicon-m-x-mark
                                        class="h-4 w-4"
                                    />
                                </div>
                            @endif

                            <div>
                                <h3
                                    class="text-sm font-black text-gray-950 dark:text-white"
                                >
                                    {{ $method['name'] }}
                                </h3>

                                <p
                                    class="mt-1 text-xs leading-5 text-gray-600 dark:text-gray-300"
                                >
                                    {{ $method['status_text'] }}
                                </p>

                                <p
                                    class="mt-2 text-[11px] leading-5 text-gray-400"
                                >
                                    Syarat:
                                    {{ $method['requirement'] }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif