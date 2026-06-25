<x-filament-widgets::widget>
    <x-filament::section>
        @php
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
        @endphp

        <div class="space-y-6">

            {{-- Header --}}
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
                        <x-heroicon-o-light-bulb class="h-7 w-7" />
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

            @if (count($insights) > 0)
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                    @foreach ($insights as $insight)
                        @php
                            $type = $insight['type'] ?? 'info';
                            $style = $styles[$type] ?? $styles['info'];
                        @endphp

                        <article
                            class="group relative overflow-hidden rounded-2xl
                                   border bg-white shadow-sm transition-all
                                   duration-300 hover:-translate-y-0.5
                                   hover:shadow-lg dark:bg-gray-900"
                            style="border-color: {{ $style['border'] }};">
                            {{-- Garis warna kiri --}}
                            <div class="absolute inset-y-0 left-0 w-1" style="background-color: {{ $style['color'] }};">
                            </div>

                            <div class="p-5 pl-6">

                                {{-- Header kartu --}}
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex min-w-0 items-start gap-3">
                                        <div class="flex h-11 w-11 shrink-0 items-center
                                                   justify-center rounded-xl"
                                            style="
                                                color: {{ $style['color'] }};
                                                background-color: {{ $style['soft'] }};
                                            ">
                                            <x-dynamic-component :component="$style['icon']" class="h-6 w-6" />
                                        </div>

                                        <div class="min-w-0">
                                            <h3
                                                class="text-base font-bold leading-6
                                                       text-gray-950 dark:text-white">
                                                {{ $insight['title'] }}
                                            </h3>

                                            <span
                                                class="mt-2 inline-flex items-center
                                                       rounded-full px-2.5 py-1
                                                       text-xs font-semibold"
                                                style="
                                                    color: {{ $style['color'] }};
                                                    background-color: {{ $style['soft'] }};
                                                ">
                                                {{ $style['label'] }}
                                            </span>
                                        </div>
                                    </div>

                                    <div
                                        class="rounded-lg p-1.5 text-gray-400
                                               transition group-hover:bg-gray-100
                                               dark:group-hover:bg-white/5">
                                        <x-heroicon-o-ellipsis-horizontal class="h-5 w-5" />
                                    </div>
                                </div>

                                {{-- Pesan insight --}}
                                <div
                                    class="mt-5 rounded-xl border border-gray-200
                                           bg-gray-50 p-4
                                           dark:border-white/10 dark:bg-white/5">
                                    <p
                                        class="text-sm font-medium leading-6
                                               text-gray-700 dark:text-gray-200">
                                        {{ $insight['message'] }}
                                    </p>
                                </div>

                                {{-- Rekomendasi --}}
                                @if (!empty($insight['recommendation']))
                                    <div class="mt-4 flex items-start gap-3 rounded-xl p-4"
                                        style="background-color: {{ $style['soft'] }};">
                                        <div class="mt-0.5 flex h-8 w-8 shrink-0
                                                   items-center justify-center
                                                   rounded-lg bg-white/70
                                                   dark:bg-black/20"
                                            style="color: {{ $style['color'] }};">
                                            <x-heroicon-o-light-bulb class="h-4 w-4" />
                                        </div>

                                        <div>
                                            <p class="text-xs font-bold uppercase
                                                       tracking-wide"
                                                style="color: {{ $style['color'] }};">
                                                Rekomendasi
                                            </p>

                                            <p
                                                class="mt-1 text-sm leading-5
                                                       text-gray-600
                                                       dark:text-gray-300">
                                                {{ $insight['recommendation'] }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Empty state --}}
                <div
                    class="rounded-2xl border border-dashed border-gray-300
                           bg-gray-50 px-6 py-12 text-center
                           dark:border-white/10 dark:bg-white/5">
                    <div
                        class="mx-auto flex h-16 w-16 items-center
                               justify-center rounded-2xl bg-gray-200/70
                               text-gray-500 dark:bg-white/10
                               dark:text-gray-400">
                        <x-heroicon-o-chart-bar-square class="h-8 w-8" />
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
            @endif

        </div>
    </x-filament::section>
</x-filament-widgets::widget>
