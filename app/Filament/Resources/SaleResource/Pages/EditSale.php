<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\DailyClosing;
use App\Models\Sale;
use App\Services\SalePricingService;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditSale extends EditRecord
{
    protected static string $resource = SaleResource::class;

    protected function beforeSave(): void
    {
        if (! $this->record->isLocked()) {
            return;
        }

        Notification::make()
            ->warning()
            ->title('Transaksi sudah terkunci')
            ->body('Transaksi pada periode yang telah ditutup tidak dapat diubah.')
            ->send();

        $this->halt();
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (Sale::isTransactionDateLocked($data['transaction_date'])) {
            throw ValidationException::withMessages([
                'data.transaction_date' => 'Tanggal transaksi berada pada periode kas yang sudah ditutup.',
            ]);
        }

        return app(SalePricingService::class)->calculate($data);
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $lastClosing = DailyClosing::query()
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $lockedRecord = $record->newQuery()
                ->whereKey($record->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lastClosing
                && (
                    $lockedRecord->transaction_date->lessThanOrEqualTo($lastClosing->created_at)
                    || Carbon::parse($data['transaction_date'])->lessThanOrEqualTo($lastClosing->created_at)
                )
            ) {
                throw ValidationException::withMessages([
                    'data.transaction_date' => 'Transaksi telah masuk ke periode kas yang ditutup.',
                ]);
            }

            $lockedRecord->update($data);

            return $lockedRecord;
        }, attempts: 3);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn (): bool => ! $this->record->isLocked()),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
