<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Models\DailyClosing;
use App\Models\Menu;
use App\Models\Sale;
use App\Models\User;
use App\Support\MenuCategories;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

protected static ?string $navigationGroup =
    'Operasional';

protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Transaksi';

    protected static ?string $pluralModelLabel = 'Transaksi Penjualan';

    protected static ?string $navigationLabel = 'Transaksi Penjualan';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Transaksi')
                    ->description('Harga transaksi dihitung otomatis dari menu dan jumlah item.')
                    ->icon('heroicon-o-receipt-percent')
                    ->schema([
                        Forms\Components\Select::make('menu_id')
                            ->label('Menu')
                            ->options(fn () => Menu::query()->orderBy('name')->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                                $menu = Menu::query()->find($state);
                                $unitPrice = (float) ($menu?->price ?? 0);
                                $quantity = max(1, (int) ($get('quantity') ?? 1));

                                $set('unit_price', $unitPrice);
                                $set('total_price', $unitPrice * $quantity);
                            })
                            ->columnSpan(2),

                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                                $quantity = max(1, (int) $state);
                                $unitPrice = (float) ($get('unit_price') ?? 0);

                                $set('total_price', $quantity * $unitPrice);
                            }),

                        Forms\Components\TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('total_price')
                            ->label('Total Harga')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->disabled()
                            ->dehydrated()
                            ->placeholder('Dihitung otomatis'),

                        Forms\Components\Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'paid' => 'Lunas',
                                'pending' => 'Pending',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('paid')
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options([
                                'cash' => 'Tunai',
                                'qris' => 'QRIS',
                                'debit' => 'Kartu Debit',
                                'credit' => 'Kartu Kredit',
                                'e-wallet' => 'E-Wallet',
                                'transfer' => 'Transfer Bank',
                            ])
                            ->default('cash')
                            ->required()
                            ->native(false),

                        Forms\Components\DateTimePicker::make('transaction_date')
                            ->label('Tanggal & Waktu Transaksi')
                            ->default(now())
                            ->maxDate(now())
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->timezone('Asia/Makassar'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Sale::query()->with('menu'))
            ->columns([
                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y, H:i')
                    ->timezone('Asia/Makassar')
                    ->sortable(),

                Tables\Columns\TextColumn::make('menu.name')
                    ->label('Menu')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('menu.category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (?string $state): string => MenuCategories::color($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable()
                    ->alignCenter()
                    ->suffix(' item'),

                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->money('IDR')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->money('IDR')
                    ->weight('bold')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'cash' => 'Tunai',
                        'qris' => 'QRIS',
                        'debit' => 'Debit',
                        'credit' => 'Kredit',
                        'e-wallet' => 'E-Wallet',
                        'transfer' => 'Transfer',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'qris' => 'info',
                        'debit', 'credit' => 'warning',
                        'e-wallet' => 'primary',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Lunas',
                        'pending' => 'Pending',
                        'cancelled' => 'Dibatalkan',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('lock_status')
                    ->label('Status Data')
                    ->badge()
                    ->getStateUsing(fn (Sale $record): string => $record->isLocked() ? 'Terkunci' : 'Aktif')
                    ->color(fn (Sale $record): string => $record->isLocked() ? 'danger' : 'success')
                    ->icon(fn (Sale $record): string => $record->isLocked()
                        ? 'heroicon-o-lock-closed'
                        : 'heroicon-o-lock-open'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options([
                        'paid' => 'Lunas',
                        'pending' => 'Pending',
                        'cancelled' => 'Dibatalkan',
                    ]),

                Tables\Filters\SelectFilter::make('menu_id')
                    ->label('Menu')
                    ->options(fn () => Menu::query()->orderBy('name')->pluck('name', 'id'))
                    ->searchable(),

                Tables\Filters\Filter::make('transaction_date')
                    ->label('Tanggal Transaksi')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Dari tanggal'),
                        Forms\Components\DatePicker::make('until')->label('Sampai tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '>=', $date)
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('transaction_date', '<=', $date)
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (Sale $record): bool => self::userIsOwner() && ! $record->isLocked()),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn (Sale $record): bool => self::userIsOwner() && ! $record->isLocked()),
            ])
            ->bulkActions([])
            ->defaultSort('transaction_date', 'desc')
            ->paginated([10, 25, 50]);
    }
   public static function shouldRegisterNavigation(): bool
{
    return false;
}

public static function getPages(): array
{
    return [
        'index' => Pages\ListSales::route('/'),
        'create' => Pages\CreateSale::route('/create'),
        'edit' => Pages\EditSale::route('/{record}/edit'),
    ];
}

/**
 * SaleResource lama tidak boleh diakses.
 *
 * Tabel sales tetap digunakan sebagai item transaksi
 * oleh TransactionResource, dashboard, closing, dan laporan.
 */
public static function canViewAny(): bool
{
    return false;
}

public static function canView(Model $record): bool
{
    return false;
}

public static function canCreate(): bool
{
    return false;
}

public static function canEdit(Model $record): bool
{
    return false;
}

public static function canDelete(Model $record): bool
{
    return false;
}

public static function canDeleteAny(): bool
{
    return false;
}

    private static function userIsOwner(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->isOwner();
    }

    private static function userIsOwnerOrAdmin(): bool
    {
        $user = Auth::user();

        return $user instanceof User && ($user->isOwner() || $user->isAdmin());
    }
}
