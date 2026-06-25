<?php

namespace App\Filament\Resources\PurchaseResource\Pages;

use App\Filament\Resources\PurchaseResource;
use App\Models\DailyClosing;
use App\Models\Purchase;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EditPurchase extends EditRecord
{
    protected static string $resource =
        PurchaseResource::class;

    protected function beforeSave(): void
    {
        if (! $this->record->isLocked()) {
            return;
        }

        Notification::make()
            ->warning()
            ->title('Pembelian sudah terkunci')
            ->body(
                'Pembelian yang telah masuk closing tidak dapat diubah.'
            )
            ->send();

        $this->halt();
    }

    protected function mutateFormDataBeforeSave(
        array $data
    ): array {
        if (
            Purchase::isPurchaseDateLocked(
                $data['purchase_date']
            )
        ) {
            throw ValidationException::withMessages([
                'data.purchase_date' =>
                    'Tanggal pembelian berada pada periode yang sudah ditutup.',
            ]);
        }

        $data['total_price'] = round(
            max(0, (float) $data['quantity'])
            *
            max(0, (float) $data['unit_price']),
            2
        );

        return $data;
    }

    protected function handleRecordUpdate(
        Model $record,
        array $data
    ): Model {
        return DB::transaction(
            function () use ($record, $data): Model {
                $lastClosing = DailyClosing::query()
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                $lockedRecord = Purchase::query()
                    ->whereKey($record->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $lastClosing
                    && (
                        $lockedRecord->purchase_date
                            ->lessThanOrEqualTo(
                                $lastClosing->created_at
                            )
                        ||
                        Carbon::parse(
                            $data['purchase_date']
                        )->lessThanOrEqualTo(
                            $lastClosing->created_at
                        )
                    )
                ) {
                    throw ValidationException::withMessages([
                        'data.purchase_date' =>
                            'Pembelian telah masuk ke periode yang ditutup.',
                    ]);
                }

                $lockedRecord->update($data);

                return $lockedRecord;
            },
            attempts: 3
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Hapus Pembelian')
                ->visible(
                    fn (): bool =>
                        ! $this->record->isLocked()
                )
                ->modalHeading(
                    'Hapus data pembelian'
                )
                ->modalDescription(
                    'Data yang dihapus akan mengubah ringkasan pengeluaran.'
                )
                ->modalSubmitActionLabel(
                    'Ya, hapus'
                ),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl(
            'index'
        );
    }
}