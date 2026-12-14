<?php

namespace App\Filament\Resources\QuestionGroups;

use App\Filament\Concerns\OnlySuperAdmin;
use App\Filament\Resources\QuestionGroups\Pages\CreateQuestionGroup;
use App\Filament\Resources\QuestionGroups\Pages\EditQuestionGroup;
use App\Filament\Resources\QuestionGroups\Pages\ListQuestionGroups;
use App\Filament\Resources\QuestionGroups\RelationManagers\QuestionsRelationManager;
use App\Filament\Resources\QuestionGroups\Schemas\QuestionGroupForm;
use App\Filament\Resources\QuestionGroups\Tables\QuestionGroupsTable;
use App\Models\QuestionGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class QuestionGroupResource extends Resource
{
    use OnlySuperAdmin;

    protected static ?string $model = QuestionGroup::class;

    protected static ?string $modelLabel = 'Question Group';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Bank Soal & Konten';

    protected static ?string $navigationLabel = 'Grup Soal';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return QuestionGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuestionGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuestionGroups::route('/'),
            'create' => CreateQuestionGroup::route('/create'),
            'edit' => EditQuestionGroup::route('/{record}/edit'),
        ];
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess() && $record->deletionBlockedReason() === null;
    }
}
