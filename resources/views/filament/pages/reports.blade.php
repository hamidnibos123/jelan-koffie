<x-filament-panels::page>
    <form wire:submit.prevent="showData">
        {{ $this->form }}

        <div class="mt-6">
            <x-filament::button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="showData"
                size="lg"
                icon="heroicon-o-magnifying-glass"
            >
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
            </x-filament::button>
        </div>
    </form>

    @if ($dataLoaded && $reportData)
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
                        {{ \Carbon\Carbon::parse(
                            $reportData['start_date']
                        )->format('d/m/Y') }}

                        sampai

                        {{ \Carbon\Carbon::parse(
                            $reportData['end_date']
                        )->format('d/m/Y') }}
                    </h2>

                    <p
                        class="mt-2 text-sm text-primary-100/75"
                    >
                        Kategori:
                        {{ $this->categoryLabel(
                            $reportData['category']
                        ) }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-filament::button
                        type="button"
                        wire:click="exportPdf"
                        wire:loading.attr="disabled"
                        wire:target="exportPdf"
                        color="danger"
                        icon="heroicon-o-document-text"
                    >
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
                    </x-filament::button>

                    <x-filament::button
                        type="button"
                        wire:click="exportExcel"
                        wire:loading.attr="disabled"
                        wire:target="exportExcel"
                        color="success"
                        icon="heroicon-o-document-arrow-down"
                    >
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
                    </x-filament::button>
                </div>
            </div>
        </section>

        {{-- Ringkasan --}}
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
                    Rp {{ number_format(
                        $reportData['total_revenue'],
                        0,
                        ',',
                        '.'
                    ) }}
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
                    {{ number_format(
                        $reportData[
                            'total_transactions'
                        ]
                    ) }}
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
                    {{ number_format(
                        $reportData['total_items']
                    ) }}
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
                    {{ number_format(
                        $reportData[
                            'total_detail_rows'
                        ]
                    ) }}
                </p>

                <p class="mt-2 text-xs text-violet-700">
                    Jumlah baris menu dalam semua nota.
                </p>
            </div>
        </div>

        {{-- Preview --}}
        <x-filament::section
            heading="Preview Detail Penjualan"
            icon="heroicon-o-table-cells"
        >
            <x-slot name="description">
                Menampilkan maksimal 10 detail menu terbaru
                dari
                {{ number_format(
                    $reportData['total_detail_rows']
                ) }}
                detail menu pada
                {{ number_format(
                    $reportData['total_transactions']
                ) }}
                nota transaksi.
            </x-slot>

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
                        @forelse (
                            $reportData['sales']
                            as $sale
                        )
                            @php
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
                            @endphp

                            <tr
                                class="transition hover:bg-primary-50/40"
                            >
                                <td
                                    class="whitespace-nowrap px-4 py-3"
                                >
                                    <span
                                        class="font-mono text-xs font-bold text-primary-700"
                                    >
                                        {{ $invoiceNumber }}
                                    </span>
                                </td>

                                <td
                                    class="whitespace-nowrap px-4 py-3"
                                >
                                    <div
                                        class="font-bold text-gray-900"
                                    >
                                        {{ $sale
                                            ->transaction_date
                                            ->timezone(
                                                'Asia/Makassar'
                                            )
                                            ->format(
                                                'd/m/Y'
                                            ) }}
                                    </div>

                                    <div
                                        class="text-xs text-gray-500"
                                    >
                                        {{ $sale
                                            ->transaction_date
                                            ->timezone(
                                                'Asia/Makassar'
                                            )
                                            ->format(
                                                'H:i'
                                            ) }}
                                        WITA
                                    </div>
                                </td>

                                <td
                                    class="px-4 py-3 font-bold text-gray-900"
                                >
                                    {{ $sale->menu?->name
                                        ?? 'Menu tidak tersedia' }}
                                </td>

                                <td class="px-4 py-3">
                                    <x-filament::badge
                                        :color="\App\Support\MenuCategories::color(
                                            $sale->menu?->category
                                        )"
                                    >
                                        {{ $sale->menu?->category
                                            ?? '-' }}
                                    </x-filament::badge>
                                </td>

                                <td
                                    class="px-4 py-3 text-right"
                                >
                                    {{ number_format(
                                        $sale->quantity
                                    ) }}
                                </td>

                                <td
                                    class="whitespace-nowrap px-4 py-3 text-right"
                                >
                                    Rp {{ number_format(
                                        $unitPrice,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td class="px-4 py-3">
                                    <x-filament::badge color="info">
                                        {{ $this
                                            ->paymentMethodLabel(
                                                $sale
                                                    ->payment_method
                                            ) }}
                                    </x-filament::badge>
                                </td>

                                <td
                                    class="whitespace-nowrap px-4 py-3 text-right font-extrabold text-gray-950"
                                >
                                    Rp {{ number_format(
                                        $sale->total_price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="8"
                                    class="px-4 py-10 text-center text-gray-500"
                                >
                                    Tidak ada data penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @else
        <x-filament::section>
            <div class="py-12 text-center">
                <div
                    class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-primary-50 text-primary-600"
                >
                    <x-heroicon-o-chart-bar-square
                        class="h-8 w-8"
                    />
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
        </x-filament::section>
    @endif
</x-filament-panels::page>