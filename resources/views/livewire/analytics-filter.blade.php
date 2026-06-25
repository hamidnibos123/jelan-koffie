<div class="p-5 sm:p-6">
    <div class="mb-5 flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-primary-600">
                Periode analisis
            </p>
            <h3 class="mt-1 text-lg font-extrabold tracking-tight text-gray-950">
                Filter dashboard
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Seluruh KPI dan grafik akan mengikuti periode yang dipilih.
            </p>
        </div>

        <div class="hidden rounded-xl bg-primary-50 p-3 text-primary-700 sm:block">
            <x-heroicon-o-calendar-days class="h-5 w-5" />
        </div>
    </div>

    <form wire:submit.prevent>
        {{ $this->form }}
    </form>
</div>
