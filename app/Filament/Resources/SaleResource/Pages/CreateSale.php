<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\DailyClosing;
use App\Models\Sale;
use App\Services\SalePricingService;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    protected function beforeCreate(): void
    {
        if (! DailyClosing::isCurrentlyClosed()) {
            return;
        }

        Notification::make()
            ->warning()
            ->title('Kas sedang ditutup')
            ->body('Mulai hari operasional baru sebelum menambahkan transaksi.')
            ->send();

        $this->halt();
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (Sale::isTransactionDateLocked($data['transaction_date'])) {
            throw ValidationException::withMessages([
                'data.transaction_date' => 'Tanggal transaksi berada pada periode kas yang sudah ditutup.',
            ]);
        }

        return app(SalePricingService::class)->calculate($data);
    }

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data): Model {
            $lastClosing = DailyClosing::query()
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if ($lastClosing && $lastClosing->new_day_started_at === null) {
                throw ValidationException::withMessages([
                    'data.transaction_date' => 'Kas sedang ditutup. Mulai hari baru terlebih dahulu.',
                ]);
            }

            if ($lastClosing && Carbon::parse($data['transaction_date'])->lessThanOrEqualTo($lastClosing->created_at)) {
                throw ValidationException::withMessages([
                    'data.transaction_date' => 'Tanggal transaksi berada pada periode kas yang sudah ditutup.',
                ]);
            }

            $model = static::getModel();

            return $model::create($data);
        }, attempts: 3);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
