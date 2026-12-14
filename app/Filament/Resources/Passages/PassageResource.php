<?php

namespace App\Filament\Resources\Passages;

use App\Filament\Concerns\OnlySuperAdmin;
use App\Filament\Resources\Passages\Pages\CreatePassage;
use App\Filament\Resources\Passages\Pages\EditPassage;
use App\Filament\Resources\Passages\Pages\ListPassages;
use App\Filament\Resources\Passages\Schemas\PassageForm;
use App\Filament\Resources\Passages\Tables\PassagesTable;
use App\Models\Passage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PassageResource extends Resource
{
    use OnlySuperAdmin;

    protected static ?string $model = Passage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    
    protected static string|UnitEnum|null $navigationGroup = 'Bank Soal & Konten';

    protected static ?string $navigationLabel = 'Teks Bacaan';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return PassageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PassagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPassages::route('/'),
            'create' => CreatePassage::route('/create'),
            'edit' => EditPassage::route('/{record}/edit'),
        ];
    }

    public static function canEdit(Model $record): bool
    {
        return static::canAccess() && ! $record->isLocked();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess() && $record->deletionBlockedReason() === null;
    }
}
