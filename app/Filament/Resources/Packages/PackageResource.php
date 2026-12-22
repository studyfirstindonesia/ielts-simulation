<?php

namespace App\Filament\Resources\Packages;

use App\Filament\Concerns\OnlySuperAdmin;
use App\Filament\Resources\Packages\Pages\CreatePackage;
use App\Filament\Resources\Packages\Pages\EditPackage;
use App\Filament\Resources\Packages\Pages\ListPackages;
use App\Models\Package;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PackageResource extends Resource
{
    use OnlySuperAdmin;

    protected static ?string $model = Package::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Pengguna';

    protected static ?string $navigationLabel = 'Paket';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama paket')->required()->maxLength(100),
            TextInput::make('price')->label('Harga')->required()->numeric()->minValue(0)->prefix('Rp'),
            TextInput::make('active_days')->label('Masa aktif (hari)')->required()->integer()->minValue(1),
            TextInput::make('max_attempts')->label('Jumlah percobaan')->required()->integer()->minValue(1),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama paket')->searchable()->sortable(),
            TextColumn::make('price')->label('Harga')->money('IDR')->sortable(),
            TextColumn::make('active_days')->label('Masa aktif')->suffix(' hari')->sortable(),
            TextColumn::make('max_attempts')->label('Percobaan')->sortable(),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPackages::route('/'),
            'create' => CreatePackage::route('/create'),
            'edit' => EditPackage::route('/{record}/edit'),
        ];
    }
}
