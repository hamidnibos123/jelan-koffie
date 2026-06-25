<x-filament-panels::page>
    <form wire:submit.prevent="showData">
        {{ $this->form }}

        <div class="mt-6">
            <x-filament::button
                type="submit"
                wire:loading.attr="disabled"
                size="lg"
                icon="heroicon-o-magnifying-glass"
            >
                Tampilkan data
            </x-filament::button>
        </div>
    </form>

    @if ($dataLoaded && $reportData)
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="stat-card-success rounded-2xl border p-6 shadow-sm">
                <p class="text-sm font-semibold text-gray-600">Total pendapatan</p>
                <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950">
                    Rp {{ number_format($reportData['total_revenue'], 0, ',', '.') }}
                </p>
            </div>

            <div class="stat-card-info rounded-2xl border p-6 shadow-sm">
                <p class="text-sm font-semibold text-gray-600">Total transaksi</p>
                <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950">
                    {{ number_format($reportData['total_transactions']) }}
                </p>
            </div>

            <div class="stat-card-warning rounded-2xl border p-6 shadow-sm">
                <p class="text-sm font-semibold text-gray-600">Total item terjual</p>
                <p class="mt-3 text-3xl font-extrabold tracking-tight text-gray-950">
                    {{ number_format($reportData['total_items']) }}
                </p>
            </div>
        </div>

        <x-filament::section
            heading="Preview transaksi"
            icon="heroicon-o-table-cells"
        >
            <x-slot name="description">
                Menampilkan {{ count($reportData['sales']) }} dari
                {{ number_format($reportData['total_transactions']) }} transaksi,
                periode {{ \Carbon\Carbon::parse($reportData['start_date'])->format('d/m/Y') }}–{{ \Carbon\Carbon::parse($reportData['end_date'])->format('d/m/Y') }}.
            </x-slot>

            <div class="overflow-x-auto rounded-xl border border-gray-100">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Menu</th>
                            <th class="px-4 py-3 text-left text-xs font-extrabold uppercase tracking-wider text-gray-500">Kategori</th>
                            <th class="px-4 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500">Qty</th>
                            <th class="px-4 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500">Harga satuan</th>
                            <th class="px-4 py-3 text-right text-xs font-extrabold uppercase tracking-wider text-gray-500">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($reportData['sales'] as $sale)
                            @php
                                $unitPrice = (float) ($sale->unit_price
                                    ?? ((float) $sale->total_price / max(1, (int) $sale->quantity)));
                            @endphp
                            <tr class="transition hover:bg-primary-50/40">
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="font-bold text-gray-900">
                                        {{ $sale->transaction_date->timezone('Asia/Makassar')->format('d/m/Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $sale->transaction_date->timezone('Asia/Makassar')->format('H:i') }} WITA
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-bold text-gray-900">
                                    {{ $sale->menu?->name ?? 'Menu tidak tersedia' }}
                                </td>
                                <td class="px-4 py-3">
                                    <x-filament::badge :color="\App\Support\MenuCategories::color($sale->menu?->category)">
                                        {{ $sale->menu?->category ?? '-' }}
                                    </x-filament::badge>
                                </td>
                                <td class="px-4 py-3 text-right">{{ number_format($sale->quantity) }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($unitPrice, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-extrabold text-gray-950">
                                    Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-6">
                <x-filament::button
                    type="button"
                    wire:click="exportPdf"
                    wire:loading.attr="disabled"
                    color="danger"
                    icon="heroicon-o-document-text"
                >
                    Unduh PDF
                </x-filament::button>

                <x-filament::button
                    type="button"
                    wire:click="exportExcel"
                    wire:loading.attr="disabled"
                    color="success"
                    icon="heroicon-o-document-arrow-down"
                >
                    Unduh Excel
                </x-filament::button>
            </div>
        </x-filament::section>
    @else
        <x-filament::section>
            <div class="py-12 text-center">
                <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-primary-50 text-primary-600">
                    <x-heroicon-o-chart-bar-square class="h-8 w-8" />
                </div>
                <h3 class="mt-5 text-lg font-extrabold text-gray-950">Laporan belum ditampilkan</h3>
                <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-gray-500">
                    Pilih periode dan kategori, kemudian klik Tampilkan data untuk melihat ringkasan transaksi.
                </p>
            </div>
        </x-filament::section>
    @endif
</x-filament-panels::page>
