<?php

namespace App\Filament\Resources\PurchaseResource\Pages;

use App\Filament\Resources\PurchaseResource;
use App\Models\DailyClosing;
use App\Models\Purchase;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreatePurchase extends CreateRecord
{
    protected static string $resource =
        PurchaseResource::class;

    protected function beforeCreate(): void
    {
        if (! DailyClosing::isCurrentlyClosed()) {
            return;
        }

        Notification::make()
            ->warning()
            ->title('Kas sedang ditutup')
            ->body(
                'Mulai hari operasional baru sebelum mencatat pembelian.'
            )
            ->send();

        $this->halt();
    }

    protected function mutateFormDataBeforeCreate(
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

        $data['created_by'] = auth()->id();

        $data['total_price'] = round(
            max(0, (float) $data['quantity'])
            *
            max(0, (float) $data['unit_price']),
            2
        );

        return $data;
    }

    protected function handleRecordCreation(
        array $data
    ): Model {
        return DB::transaction(
            function () use ($data): Model {
                $lastClosing = DailyClosing::query()
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if (
                    $lastClosing
                    && $lastClosing->new_day_started_at === null
                ) {
                    throw ValidationException::withMessages([
                        'data.purchase_date' =>
                            'Kas sedang ditutup. Mulai hari baru terlebih dahulu.',
                    ]);
                }

                if (
                    $lastClosing
                    && Carbon::parse(
                        $data['purchase_date']
                    )->lessThanOrEqualTo(
                        $lastClosing->created_at
                    )
                ) {
                    throw ValidationException::withMessages([
                        'data.purchase_date' =>
                            'Tanggal pembelian berada pada periode yang sudah ditutup.',
                    ]);
                }

                $model = static::getModel();

                return $model::create($data);
            },
            attempts: 3
        );
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl(
            'index'
        );
    }
}