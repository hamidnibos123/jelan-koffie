<?php

namespace App\Filament\Resources\MenuResource\Pages;

use App\Filament\Resources\MenuResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMenu extends EditRecord
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Hapus Menu')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->disabled(
                    fn (): bool => $this->record
                        ->sales()
                        ->exists()
                )
                ->tooltip(
                    fn (): string => $this->record
                        ->sales()
                        ->exists()
                            ? 'Menu tidak dapat dihapus karena sudah memiliki riwayat transaksi.'
                            : 'Hapus menu ini'
                )
                ->modalHeading('Hapus menu')
                ->modalDescription(
                    'Menu yang dihapus tidak dapat dikembalikan.'
                )
                ->modalSubmitActionLabel('Ya, hapus'),
        ];
    }
}