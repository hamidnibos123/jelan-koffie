<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use App\Support\MenuCategories;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Manajemen Menu';

    protected static ?string $modelLabel = 'Menu';

    protected static ?string $pluralModelLabel = 'Daftar Menu';

    protected static ?string $navigationLabel = 'Menu';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Menu')
                    ->description('Kelola identitas, kategori, dan harga jual menu.')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Menu')
                            ->prefixIcon('heroicon-o-tag')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Espresso, Cappuccino')
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('price')
                            ->label('Harga')
                            ->prefixIcon('heroicon-o-banknotes')
                            ->prefix('Rp')
                            ->required()
                            ->numeric()
                            ->step(1000)
                            ->placeholder('25000')
                            ->minValue(0),

                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->prefixIcon('heroicon-o-squares-2x2')
                            ->options(MenuCategories::OPTIONS)
                            ->required()
                            ->searchable()
                            ->native(false)
                            ->placeholder('Pilih kategori'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Menu')
                    ->icon('heroicon-o-book-open')
                    ->iconColor('primary')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (?string $state): string => MenuCategories::color($state))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_sold')
                    ->label('Total Terjual')
                    ->numeric()
                    ->sortable()
                    ->default(0)
                    ->suffix(' item'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Filter Kategori')
                    ->options(MenuCategories::OPTIONS)
                    ->native(false),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square'),

               Tables\Actions\DeleteAction::make()
    ->label('Hapus')
    ->icon('heroicon-o-trash')
    ->color('danger')
    ->disabled(
        fn (Menu $record): bool => $record->sales()->exists()
    )
    ->tooltip(
        fn (Menu $record): string => $record->sales()->exists()
            ? 'Menu tidak dapat dihapus karena sudah memiliki riwayat transaksi.'
            : 'Hapus menu'
    )
    ->requiresConfirmation()
    ->modalHeading('Hapus menu')
    ->modalDescription(
        'Menu yang dihapus tidak dapat dikembalikan.'
    )
    ->modalSubmitActionLabel('Ya, hapus'),
            ])
            ->bulkActions([])
            ->emptyStateIcon('heroicon-o-book-open')
            ->emptyStateHeading('Belum ada menu')
            ->emptyStateDescription('Tambahkan menu pertama untuk mulai mengelola produk kafe.')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Menu')
                    ->icon('heroicon-o-plus'),
            ])
            ->defaultSort('name')
            ->striped();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withSum('sales as total_sold', 'quantity');
    }

    public static function canDelete(Model $record): bool
    {
        return $record instanceof Menu && ! $record->sales()->exists();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit' => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}
