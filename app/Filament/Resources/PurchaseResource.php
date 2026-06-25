<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchaseResource\Pages;
use App\Models\DailyClosing;
use App\Models\Purchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PurchaseResource extends Resource
{
    protected static ?string $model = Purchase::class;

    protected static ?string $navigationIcon =
        'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup =
        'Operasional';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel =
        'Pembelian Bahan';

    protected static ?string $modelLabel =
        'Pembelian';

    protected static ?string $pluralModelLabel =
        'Pembelian Bahan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(
                    'Informasi Pembelian'
                )
                    ->description(
                        'Catat bahan atau kebutuhan operasional yang dibeli.'
                    )
                    ->icon('heroicon-o-shopping-bag')
                    ->schema([
                        Forms\Components\DateTimePicker::make(
                            'purchase_date'
                        )
                            ->label('Tanggal Pembelian')
                            ->default(now())
                            ->maxDate(now())
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y H:i')
                            ->timezone('Asia/Makassar'),

                        Forms\Components\TextInput::make(
                            'supplier_name'
                        )
                            ->label('Supplier')
                            ->required()
                            ->maxLength(255)
                            ->placeholder(
                                'Contoh: Toko Makmur'
                            )
                            ->prefixIcon(
                                'heroicon-o-building-storefront'
                            ),

                        Forms\Components\TextInput::make(
                            'item_name'
                        )
                            ->label('Nama Bahan/Barang')
                            ->required()
                            ->maxLength(255)
                            ->placeholder(
                                'Contoh: Biji kopi Arabika'
                            )
                            ->prefixIcon(
                                'heroicon-o-cube'
                            ),

                        Forms\Components\TextInput::make(
                            'quantity'
                        )
                            ->label('Jumlah')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(0.01)
                            ->step(0.01)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                function (
                                    $state,
                                    callable $get,
                                    callable $set
                                ): void {
                                    self::updateTotal(
                                        $get,
                                        $set
                                    );
                                }
                            ),

                        Forms\Components\Select::make(
                            'unit'
                        )
                            ->label('Satuan')
                            ->options(
                                self::unitOptions()
                            )
                            ->default('pcs')
                            ->required()
                            ->native(false)
                            ->searchable(),

                        Forms\Components\TextInput::make(
                            'unit_price'
                        )
                            ->label('Harga Satuan')
                            ->prefix('Rp')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                function (
                                    $state,
                                    callable $get,
                                    callable $set
                                ): void {
                                    self::updateTotal(
                                        $get,
                                        $set
                                    );
                                }
                            ),

                        Forms\Components\TextInput::make(
                            'total_price'
                        )
                            ->label('Total Pembelian')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->default(0)
                            ->helperText(
                                'Dihitung otomatis dari jumlah × harga satuan.'
                            ),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                        'xl' => 3,
                    ]),

                Forms\Components\Section::make(
                    'Pembayaran dan Catatan'
                )
                    ->description(
                        'Lengkapi status pembayaran dan informasi tambahan.'
                    )
                    ->icon('heroicon-o-banknotes')
                    ->schema([
                        Forms\Components\Select::make(
                            'payment_method'
                        )
                            ->label('Metode Pembayaran')
                            ->options(
                                self::paymentMethodOptions()
                            )
                            ->default('cash')
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make(
                            'payment_status'
                        )
                            ->label('Status Pembayaran')
                            ->options([
                                'paid' => 'Lunas',
                                'pending' => 'Belum Lunas',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('paid')
                            ->required()
                            ->native(false),

                        Forms\Components\Textarea::make(
                            'notes'
                        )
                            ->label('Catatan')
                            ->placeholder(
                                'Opsional: nomor nota, detail barang, atau keterangan lain.'
                            )
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn (Builder $query): Builder =>
                    $query->with('createdBy')
            )
            ->columns([
                Tables\Columns\TextColumn::make(
                    'purchase_date'
                )
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->timezone('Asia/Makassar')
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'item_name'
                )
                    ->label('Bahan/Barang')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(
                        fn (Purchase $record): string =>
                            $record->supplier_name
                    ),

                Tables\Columns\TextColumn::make(
                    'quantity'
                )
                    ->label('Jumlah')
                    ->formatStateUsing(
                        function (
                            $state,
                            Purchase $record
                        ): string {
                            $quantity = number_format(
                                (float) $state,
                                2,
                                ',',
                                '.'
                            );

                            $quantity = rtrim(
                                rtrim($quantity, '0'),
                                ','
                            );

                            return $quantity . ' ' .
                                $record->unit;
                        }
                    )
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'unit_price'
                )
                    ->label('Harga Satuan')
                    ->money('IDR')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make(
                    'total_price'
                )
                    ->label('Total')
                    ->money('IDR')
                    ->weight('bold')
                    ->sortable()
                    ->summarize(
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total Data Tampil')
                            ->money('IDR')
                    ),

                Tables\Columns\TextColumn::make(
                    'payment_method'
                )
                    ->label('Metode')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string =>
                            self::paymentMethodOptions()[$state]
                                ?? $state
                    )
                    ->color(
                        fn (string $state): string =>
                            match ($state) {
                                'cash' => 'success',
                                'qris' => 'info',
                                'transfer' => 'primary',
                                'debit',
                                'credit' => 'warning',
                                'e-wallet' => 'info',
                                default => 'gray',
                            }
                    ),

                Tables\Columns\TextColumn::make(
                    'payment_status'
                )
                    ->label('Status Bayar')
                    ->badge()
                    ->formatStateUsing(
                        fn (string $state): string =>
                            match ($state) {
                                'paid' => 'Lunas',
                                'pending' => 'Belum Lunas',
                                'cancelled' => 'Dibatalkan',
                                default => $state,
                            }
                    )
                    ->color(
                        fn (string $state): string =>
                            match ($state) {
                                'paid' => 'success',
                                'pending' => 'warning',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }
                    ),

                Tables\Columns\TextColumn::make(
                    'lock_status'
                )
                    ->label('Status Data')
                    ->badge()
                    ->getStateUsing(
                        fn (Purchase $record): string =>
                            $record->isLocked()
                                ? 'Terkunci'
                                : 'Aktif'
                    )
                    ->color(
                        fn (Purchase $record): string =>
                            $record->isLocked()
                                ? 'danger'
                                : 'success'
                    )
                    ->icon(
                        fn (Purchase $record): string =>
                            $record->isLocked()
                                ? 'heroicon-o-lock-closed'
                                : 'heroicon-o-lock-open'
                    ),

                Tables\Columns\TextColumn::make(
                    'createdBy.name'
                )
                    ->label('Dicatat Oleh')
                    ->default('-')
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make(
                    'payment_status'
                )
                    ->label('Status Pembayaran')
                    ->options([
                        'paid' => 'Lunas',
                        'pending' => 'Belum Lunas',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->native(false),

                Tables\Filters\SelectFilter::make(
                    'payment_method'
                )
                    ->label('Metode Pembayaran')
                    ->options(
                        self::paymentMethodOptions()
                    )
                    ->native(false),

                Tables\Filters\SelectFilter::make(
                    'supplier_name'
                )
                    ->label('Supplier')
                    ->options(
                        fn (): array => Purchase::query()
                            ->whereNotNull(
                                'supplier_name'
                            )
                            ->where(
                                'supplier_name',
                                '!=',
                                ''
                            )
                            ->distinct()
                            ->orderBy(
                                'supplier_name'
                            )
                            ->pluck(
                                'supplier_name',
                                'supplier_name'
                            )
                            ->toArray()
                    )
                    ->searchable()
                    ->native(false),

                Tables\Filters\Filter::make(
                    'purchase_date'
                )
                    ->label('Tanggal Pembelian')
                    ->form([
                        Forms\Components\DatePicker::make(
                            'from'
                        )
                            ->label('Dari Tanggal')
                            ->native(false),

                        Forms\Components\DatePicker::make(
                            'until'
                        )
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(
                        function (
                            Builder $query,
                            array $data
                        ): Builder {
                            return $query
                                ->when(
                                    $data['from'] ?? null,
                                    fn (
                                        Builder $query,
                                        $date
                                    ): Builder =>
                                        $query->whereDate(
                                            'purchase_date',
                                            '>=',
                                            $date
                                        )
                                )
                                ->when(
                                    $data['until'] ?? null,
                                    fn (
                                        Builder $query,
                                        $date
                                    ): Builder =>
                                        $query->whereDate(
                                            'purchase_date',
                                            '<=',
                                            $date
                                        )
                                );
                        }
                    ),
            ])
            ->actions([
                /*
                |--------------------------------------------------------------------------
                | Tombol Edit
                |--------------------------------------------------------------------------
                |
                | Menggunakan Action biasa agar tombol tetap terlihat.
                | Jika record sudah masuk closing, tombol akan dinonaktifkan.
                |
                */

                Tables\Actions\Action::make('edit')
                    ->label('Edit')
                    ->icon(
                        'heroicon-o-pencil-square'
                    )
                    ->color('gray')
                    ->url(
                        fn (Purchase $record): ?string =>
                            $record->isLocked()
                                ? null
                                : static::getUrl(
                                    'edit',
                                    [
                                        'record' =>
                                            $record,
                                    ]
                                )
                    )
                    ->disabled(
                        fn (Purchase $record): bool =>
                            $record->isLocked()
                    )
                    ->tooltip(
                        fn (Purchase $record): string =>
                            $record->isLocked()
                                ? 'Data sudah masuk closing dan tidak dapat diubah.'
                                : 'Edit pembelian'
                    ),

                /*
                |--------------------------------------------------------------------------
                | Tombol Hapus
                |--------------------------------------------------------------------------
                |
                | Penghapusan diperiksa lagi di sisi server.
                |
                */

                Tables\Actions\Action::make('delete')
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->disabled(
                        fn (Purchase $record): bool =>
                            $record->isLocked()
                    )
                    ->tooltip(
                        fn (Purchase $record): string =>
                            $record->isLocked()
                                ? 'Data sudah masuk closing dan tidak dapat dihapus.'
                                : 'Hapus pembelian'
                    )
                    ->requiresConfirmation()
                    ->modalHeading(
                        'Hapus data pembelian'
                    )
                    ->modalDescription(
                        'Data yang dihapus akan mengubah ringkasan pengeluaran.'
                    )
                    ->modalSubmitActionLabel(
                        'Ya, hapus'
                    )
                    ->action(
                        function (
                            Purchase $record
                        ): void {
                            if ($record->isLocked()) {
                                Notification::make()
                                    ->warning()
                                    ->title(
                                        'Pembelian sudah terkunci'
                                    )
                                    ->body(
                                        'Data yang telah masuk closing tidak dapat dihapus.'
                                    )
                                    ->send();

                                return;
                            }

                            $record->delete();

                            Notification::make()
                                ->success()
                                ->title(
                                    'Pembelian berhasil dihapus'
                                )
                                ->send();
                        }
                    ),
            ])
            ->bulkActions([])
            ->defaultSort(
                'purchase_date',
                'desc'
            )
            ->emptyStateIcon(
                'heroicon-o-shopping-bag'
            )
            ->emptyStateHeading(
                'Belum ada pembelian'
            )
            ->emptyStateDescription(
                'Catat pembelian bahan atau kebutuhan operasional pertama.'
            )
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Catat Pembelian')
                    ->icon('heroicon-o-plus')
                    ->visible(
                        fn (): bool =>
                            static::canCreate()
                    ),
            ])
            ->striped();
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user
            && (
                $user->isAdmin()
                || $user->isOwner()
            );
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();

        return $user
            && (
                $user->isAdmin()
                || $user->isOwner()
            )
            && ! DailyClosing::isCurrentlyClosed();
    }

    public static function canEdit(
        Model $record
    ): bool {
        $user = auth()->user();

        return $record instanceof Purchase
            && $user
            && (
                $user->isAdmin()
                || $user->isOwner()
            )
            && ! $record->isLocked();
    }

    public static function canDelete(
        Model $record
    ): bool {
        return static::canEdit($record);
    }

    public static function getPages(): array
    {
        return [
            'index' =>
                Pages\ListPurchases::route('/'),

            'create' =>
                Pages\CreatePurchase::route(
                    '/create'
                ),

            'edit' =>
                Pages\EditPurchase::route(
                    '/{record}/edit'
                ),
        ];
    }

    private static function updateTotal(
        callable $get,
        callable $set
    ): void {
        $quantity = max(
            0,
            (float) (
                $get('quantity') ?? 0
            )
        );

        $unitPrice = max(
            0,
            (float) (
                $get('unit_price') ?? 0
            )
        );

        $set(
            'total_price',
            round(
                $quantity * $unitPrice,
                2
            )
        );
    }

    private static function unitOptions(): array
    {
        return [
            'kg' => 'Kilogram (kg)',
            'gram' => 'Gram',
            'liter' => 'Liter',
            'ml' => 'Mililiter (ml)',
            'pcs' => 'Pcs',
            'pack' => 'Pack',
            'box' => 'Box',
            'botol' => 'Botol',
            'kaleng' => 'Kaleng',
            'karung' => 'Karung',
        ];
    }

    private static function paymentMethodOptions(): array
    {
        return [
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            'debit' => 'Kartu Debit',
            'credit' => 'Kartu Kredit',
            'e-wallet' => 'E-Wallet',
        ];
    }
}