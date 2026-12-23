<?php

namespace App\Filament\Resources\TestVersions;

use App\Filament\Concerns\OnlySuperAdmin;
use App\Filament\Resources\TestVersions\Pages\CreateTestVersion;
use App\Filament\Resources\TestVersions\Pages\EditTestVersion;
use App\Filament\Resources\TestVersions\Pages\ListTestVersions;
use App\Filament\Resources\TestVersions\RelationManagers\SectionsRelationManager;
use App\Filament\Resources\TestVersions\Schemas\TestVersionForm;
use App\Filament\Resources\TestVersions\Tables\TestVersionsTable;
use App\Models\TestVersion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class TestVersionResource extends Resource
{
    use OnlySuperAdmin;

    protected static ?string $model = TestVersion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Bank Soal & Konten';

    protected static ?string $navigationLabel = 'Paket Tes';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return TestVersionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestVersionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            SectionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestVersions::route('/'),
            'create' => CreateTestVersion::route('/create'),
            'edit' => EditTestVersion::route('/{record}/edit'),
        ];
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess() && $record->deletionBlockedReason() === null;
    }
}
