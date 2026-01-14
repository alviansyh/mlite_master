<?php
namespace App\Filament\Mar\Resources;

use App\Filament\Mar\Resources\SupplierResource\Pages;
use App\Models\Supplier;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class SupplierResource extends Resource
{
    protected static ?string $model           = Supplier::class;
    protected static ?string $navigationLabel = 'Vendor';
    protected static ?string $modelLabel      = 'Vendor';
    protected static ?int $navigationSort     = 1;
    protected static ?string $navigationIcon  = 'heroicon-o-building-storefront';

    public static function form(Form $form): Form
    {
        $location      = $state      = [];
        $data_location = Storage::json('json/data_location.json');
        if (is_array($data_location)) {
            $location = Collect($data_location['data']);
            $state    = $location->pluck('nama', 'nama');
        }

        return $form
            ->schema([
                Section::make(ucwords('informasi vendor'))
                    ->schema([

                        TextInput::make('code')
                            ->label(ucwords('kode vendor'))
                            ->dehydrateStateUsing(fn(string $state): string => strtoupper($state))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('name')
                            ->label(ucwords('nama vendor'))
                            ->required()
                            ->maxLength(255),
                        Select::make('state')
                            ->label(ucwords('provinsi'))
                            ->live()
                            ->options($state)
                            ->searchable(),
                        Select::make('city')
                            ->label(ucwords('kota / kab'))
                            ->options(function (Get $get) use ($location) {
                                $cities = [];
                                if (filled($get('state'))) {
                                    $cities = Collect($location->where('nama', $get('state'))->first()['cities'])->pluck('nama', 'nama');
                                }
                                return $cities;
                            })
                            ->disabled(fn(Get $get): bool => ! filled($get('state')))
                            ->searchable(),
                        TextInput::make('postcode')
                            ->label(ucwords('kode pos'))
                            ->mask('9999999999')
                            ->maxLength(10),
                        TextInput::make('fax_number')
                            ->label(ucwords('fax'))
                        // ->tel()
                        // ->telRegex('/^(\+62|62|0)8[1-9][0-9]{6,9}$/')
                            ->maxLength(20),
                        Textarea::make('address')
                            ->label(ucwords('alamat'))
                            ->placeholder('Alamat  No.  RT/RW  Kel.  Kec.')
                        // ->columnSpanFull()
                            ->maxLength(1300),
                        TextInput::make('phone_number_1')
                            ->label(ucwords('telephone'))
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('phone_number_2')
                            ->label(ucwords('whatsapp'))
                            ->tel()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('npwp')
                            ->maxLength(255),
                        TextInput::make('bank')
                            ->maxLength(255),
                        TextInput::make('bank_account')
                            ->maxLength(255),
                        TextInput::make('delivery_term')
                            ->required()
                            ->numeric()
                            ->default(0),
                        TextInput::make('term_of_payment')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Textarea::make('notes')
                            ->columnSpanFull(),
                        TextInput::make('created_by')
                            ->numeric(),
                        TextInput::make('updated_by')
                            ->numeric(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('state')
                    ->searchable(),
                Tables\Columns\TextColumn::make('city')
                    ->searchable(),
                Tables\Columns\TextColumn::make('postcode')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone_number_1')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone_number_2')
                    ->searchable(),
                Tables\Columns\TextColumn::make('fax_number')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('npwp')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bank')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bank_account')
                    ->searchable(),
                Tables\Columns\TextColumn::make('delivery_term')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('term_of_payment')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_by')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_by')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit'   => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}
