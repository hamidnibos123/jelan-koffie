<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaction extends CreateRecord
{
    protected static string $resource =
        TransactionResource::class;

    protected static ?string $title =
        'Buat Transaksi Penjualan';

    protected function afterCreate(): void
    {
        $this->record
            ->load('items')
            ->recalculateTotal();
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl(
            'index'
        );
    }
}