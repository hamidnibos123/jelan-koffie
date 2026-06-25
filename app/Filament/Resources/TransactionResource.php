<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\DailyClosing;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon =
        'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup =
        'Operasional';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel =
        'Transaksi';

    protected static ?string $pluralModelLabel =
        'Transaksi Penjualan';

    protected static ?string $navigationLabel =
        'Transaksi Penjualan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(
                    'Informasi Nota'
                )
                    ->description(
                        'Satu nota dapat berisi beberapa menu sekaligus.'
                    )
                    ->icon('heroicon-o-receipt-percent')
                    ->schema([
                        Forms\Components\TextInput::make(
                            'invoice_number'
                        )
                            ->label('Nomor Nota')
                            ->placeholder(
                                'Dibuat otomatis setelah disimpan'
                            )
                            ->disabled()
                            ->dehydrated(false),

                        Forms\Components\DateTimePicker::make(
                            'transaction_date'
                        )
                            ->label(
                                'Tanggal & Waktu Transaksi'
                            )
                            ->default(
                                now('Asia/Makassar')
                            )
                            ->maxDate(
                                now('Asia/Makassar')
                            )
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat(
                                'd/m/Y H:i'
                            )
                            ->timezone(
                                'Asia/Makassar'
                            ),

                        Forms\Components\Select::make(
                            'payment_status'
                        )
                            ->label(
                                'Status Pembayaran'
                            )
                            ->options([
                                'paid' => 'Lunas',
                                'pending' => 'Pending',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('paid')
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make(
                            'payment_method'
                        )
                            ->label(
                                'Metode Pembayaran'
                            )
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

                        Forms\Components\Textarea::make(
                            'notes'
                        )
                            ->label('Catatan')
                            ->placeholder(
                                'Catatan transaksi bersifat opsional.'
                            )
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns([
                        'default' => 1,
                        'md' => 2,
                    ]),

                Forms\Components\Section::make(
                    'Daftar Pesanan'
                )
                    ->description(
                        'Tambahkan semua menu yang dibeli pelanggan ke dalam satu nota.'
                    )
                    ->icon('heroicon-o-clipboard-document-list')
                    ->schema([
                        Forms\Components\Repeater::make(
                            'items'
                        )
                            ->label('Item Pesanan')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make(
                                    'menu_id'
                                )
                                    ->label('Menu')
                                    ->options(
                                        fn () => Menu::query()
                                            ->orderBy('name')
                                            ->pluck(
                                                'name',
                                                'id'
                                            )
                                    )
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->reactive()
                                    ->afterStateUpdated(
                                        function (
                                            $state,
                                            callable $get,
                                            callable $set
                                        ): void {
                                            $menu = Menu::query()
                                                ->find($state);

                                            $unitPrice = (float) (
                                                $menu?->price
                                                ?? 0
                                            );

                                            $quantity = max(
                                                1,
                                                (int) (
                                                    $get(
                                                        'quantity'
                                                    )
                                                    ?? 1
                                                )
                                            );

                                            $set(
                                                'unit_price',
                                                $unitPrice
                                            );

                                            $set(
                                                'total_price',
                                                $unitPrice
                                                * $quantity
                                            );
                                        }
                                    )
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 2,
                                    ]),

                                Forms\Components\TextInput::make(
                                    'quantity'
                                )
                                    ->label('Jumlah')
                                    ->required()
                                    ->numeric()
                                    ->integer()
                                    ->default(1)
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(
                                        function (
                                            $state,
                                            callable $get,
                                            callable $set
                                        ): void {
                                            $quantity = max(
                                                1,
                                                (int) $state
                                            );

                                            $unitPrice = (float) (
                                                $get(
                                                    'unit_price'
                                                )
                                                ?? 0
                                            );

                                            $set(
                                                'total_price',
                                                $quantity
                                                * $unitPrice
                                            );
                                        }
                                    ),

                                Forms\Components\TextInput::make(
                                    'unit_price'
                                )
                                    ->label('Harga Satuan')
                                    ->prefix('Rp')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->default(0),

                                Forms\Components\TextInput::make(
                                    'total_price'
                                )
                                    ->label('Subtotal')
                                    ->prefix('Rp')
                                    ->numeric()
                                    ->disabled()
                                    ->dehydrated()
                                    ->default(0),
                            ])
                            ->columns([
                                'default' => 1,
                                'md' => 5,
                            ])
                            ->defaultItems(1)
                            ->minItems(1)
                            ->addActionLabel(
                                'Tambah Menu'
                            )
                            ->deleteAction(
                                fn (
                                    Forms\Components\Actions\Action $action
                                ) => $action
                                    ->requiresConfirmation()
                                    ->modalHeading(
                                        'Hapus item pesanan?'
                                    )
                            )
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(
                                function (
                                    array $state
                                ): ?string {
                                    if (
                                        empty(
                                            $state['menu_id']
                                        )
                                    ) {
                                        return 'Menu baru';
                                    }

                                    $menuName =
                                        Menu::query()
                                            ->whereKey(
                                                $state[
                                                    'menu_id'
                                                ]
                                            )
                                            ->value('name');

                                    $quantity = max(
                                        1,
                                        (int) (
                                            $state[
                                                'quantity'
                                            ]
                                            ?? 1
                                        )
                                    );

                                    return sprintf(
                                        '%s × %d',
                                        $menuName
                                            ?? 'Menu',
                                        $quantity
                                    );
                                }
                            )
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make(
                            'grand_total_preview'
                        )
                            ->label(
                                'Perkiraan Total Nota'
                            )
                            ->content(
                                function (
                                    callable $get
                                ): string {
                                    $items = $get(
                                        'items'
                                    ) ?? [];

                                    $total = collect(
                                        $items
                                    )->sum(
                                        fn (
                                            array $item
                                        ): float =>
                                            (float) (
                                                $item[
                                                    'total_price'
                                                ]
                                                ?? 0
                                            )
                                    );

                                    return 'Rp '
                                        . number_format(
                                            $total,
                                            0,
                                            ',',
                                            '.'
                                        );
                                }
                            )
                            ->extraAttributes([
                                'class' =>
                                    'text-2xl font-extrabold text-primary-700',
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(
        Table $table
    ): Table {
        return $table
            ->query(
                fn (): Builder =>
                    Transaction::query()
                        ->with([
                            'items.menu',
                            'createdBy',
                        ])
                        ->withCount('items')
            )
            ->columns([
                Tables\Columns\TextColumn::make(
                    'invoice_number'
                )
                    ->label('Nomor Nota')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage(
                        'Nomor nota disalin'
                    )
                    ->weight('bold'),

                Tables\Columns\TextColumn::make(
                    'transaction_date'
                )
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y, H:i')
                    ->timezone(
                        'Asia/Makassar'
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'items.menu.name'
                )
                    ->label('Menu')
                    ->listWithLineBreaks()
                    ->limitList(3)
                    ->expandableLimitedList()
                    ->searchable(),

                Tables\Columns\TextColumn::make(
                    'total_items'
                )
                    ->label('Jumlah Item')
                    ->getStateUsing(
                        fn (
                            Transaction $record
                        ): int =>
                            (int) $record->items
                                ->sum('quantity')
                    )
                    ->suffix(' item')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make(
                    'items_count'
                )
                    ->label('Jenis Menu')
                    ->suffix(' menu')
                    ->alignCenter()
                    ->toggleable(),

                Tables\Columns\TextColumn::make(
                    'total_amount'
                )
                    ->label('Total Nota')
                    ->money('IDR')
                    ->weight('bold')
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'payment_method'
                )
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(
                        fn (
                            string $state
                        ): string => match (
                            $state
                        ) {
                            'cash' => 'Tunai',
                            'qris' => 'QRIS',
                            'debit' => 'Debit',
                            'credit' => 'Kredit',
                            'e-wallet' => 'E-Wallet',
                            'transfer' => 'Transfer',
                            default => $state,
                        }
                    )
                    ->color(
                        fn (
                            string $state
                        ): string => match (
                            $state
                        ) {
                            'cash' => 'success',
                            'qris' => 'info',
                            'debit',
                            'credit' => 'warning',
                            'e-wallet' => 'primary',
                            'transfer' => 'gray',
                            default => 'gray',
                        }
                    ),

                Tables\Columns\TextColumn::make(
                    'payment_status'
                )
                    ->label(
                        'Status Pembayaran'
                    )
                    ->badge()
                    ->formatStateUsing(
                        fn (
                            string $state
                        ): string => match (
                            $state
                        ) {
                            'paid' => 'Lunas',
                            'pending' => 'Pending',
                            'cancelled' =>
                                'Dibatalkan',
                            default => $state,
                        }
                    )
                    ->color(
                        fn (
                            string $state
                        ): string => match (
                            $state
                        ) {
                            'paid' => 'success',
                            'pending' => 'warning',
                            'cancelled' =>
                                'danger',
                            default => 'gray',
                        }
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make(
                    'createdBy.name'
                )
                    ->label('Dicatat Oleh')
                    ->default('-')
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                Tables\Columns\TextColumn::make(
                    'lock_status'
                )
                    ->label('Status Data')
                    ->badge()
                    ->getStateUsing(
                        fn (
                            Transaction $record
                        ): string =>
                            $record->isLocked()
                                ? 'Terkunci'
                                : 'Aktif'
                    )
                    ->color(
                        fn (
                            Transaction $record
                        ): string =>
                            $record->isLocked()
                                ? 'danger'
                                : 'success'
                    )
                    ->icon(
                        fn (
                            Transaction $record
                        ): string =>
                            $record->isLocked()
                                ? 'heroicon-o-lock-closed'
                                : 'heroicon-o-lock-open'
                    ),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make(
                    'payment_status'
                )
                    ->label(
                        'Status Pembayaran'
                    )
                    ->options([
                        'paid' => 'Lunas',
                        'pending' => 'Pending',
                        'cancelled' =>
                            'Dibatalkan',
                    ]),

                Tables\Filters\SelectFilter::make(
                    'payment_method'
                )
                    ->label(
                        'Metode Pembayaran'
                    )
                    ->options([
                        'cash' => 'Tunai',
                        'qris' => 'QRIS',
                        'debit' => 'Debit',
                        'credit' => 'Kredit',
                        'e-wallet' => 'E-Wallet',
                        'transfer' =>
                            'Transfer Bank',
                    ]),

                Tables\Filters\Filter::make(
                    'transaction_date'
                )
                    ->label(
                        'Tanggal Transaksi'
                    )
                    ->form([
                        Forms\Components\DatePicker::make(
                            'from'
                        )
                            ->label(
                                'Dari tanggal'
                            )
                            ->native(false),

                        Forms\Components\DatePicker::make(
                            'until'
                        )
                            ->label(
                                'Sampai tanggal'
                            )
                            ->native(false),
                    ])
                    ->query(
                        function (
                            Builder $query,
                            array $data
                        ): Builder {
                            return $query
                                ->when(
                                    $data['from']
                                        ?? null,
                                    fn (
                                        Builder $query,
                                        $date
                                    ): Builder =>
                                        $query
                                            ->whereDate(
                                                'transaction_date',
                                                '>=',
                                                $date
                                            )
                                )
                                ->when(
                                    $data['until']
                                        ?? null,
                                    fn (
                                        Builder $query,
                                        $date
                                    ): Builder =>
                                        $query
                                            ->whereDate(
                                                'transaction_date',
                                                '<=',
                                                $date
                                            )
                                );
                        }
                    ),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(
                        fn (
                            Transaction $record
                        ): bool =>
                            self::userIsOwner()
                            && ! $record
                                ->isLocked()
                    ),

                Tables\Actions\DeleteAction::make()
                    ->visible(
                        fn (
                            Transaction $record
                        ): bool =>
                            self::userIsOwner()
                            && ! $record
                                ->isLocked()
                    )
                    ->requiresConfirmation()
                    ->modalHeading(
                        'Hapus transaksi?'
                    )
                    ->modalDescription(
                        'Nota dan seluruh item di dalamnya akan dihapus.'
                    ),
            ])
            ->bulkActions([])
            ->defaultSort(
                'transaction_date',
                'desc'
            )
            ->paginated([
                10,
                25,
                50,
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' =>
                Pages\ListTransactions::route(
                    '/'
                ),

            'create' =>
                Pages\CreateTransaction::route(
                    '/create'
                ),

            'edit' =>
                Pages\EditTransaction::route(
                    '/{record}/edit'
                ),
        ];
    }

    public static function canViewAny(): bool
    {
        return self::userIsOwnerOrAdmin();
    }

    public static function canCreate(): bool
    {
        return self::userIsOwnerOrAdmin()
            && ! DailyClosing::isCurrentlyClosed();
    }

    public static function canEdit(
        Model $record
    ): bool {
        return $record instanceof Transaction
            && self::userIsOwner()
            && ! $record->isLocked();
    }

    public static function canDelete(
        Model $record
    ): bool {
        return self::canEdit($record);
    }

    private static function userIsOwner(): bool
    {
        $user = Auth::user();

        return $user instanceof User
            && $user->isOwner();
    }

    private static function userIsOwnerOrAdmin(): bool
    {
        $user = Auth::user();

        return $user instanceof User
            && (
                $user->isOwner()
                || $user->isAdmin()
            );
    }
}