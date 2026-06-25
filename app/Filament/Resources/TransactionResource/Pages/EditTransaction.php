<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransaction extends EditRecord
{
    protected static string $resource =
        TransactionResource::class;

    protected static ?string $title =
        'Edit Transaksi Penjualan';

    protected function afterSave(): void
    {
        $this->record
            ->load('items')
            ->recalculateTotal();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading(
                    'Hapus transaksi?'
                )
                ->modalDescription(
                    'Nota dan seluruh item menu di dalamnya akan dihapus.'
                ),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl(
            'index'
        );
    }
}