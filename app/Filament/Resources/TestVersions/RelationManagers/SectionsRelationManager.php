<?php

namespace App\Filament\Resources\TestVersions\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Unique;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    protected static ?string $title = 'Section';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()?->role === 'super_admin' && parent::canViewForRecord($ownerRecord, $pageClass);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('skill')->label('Bagian')
                    ->options(['reading' => 'Reading'])
                    ->default('reading')->required(),
                TextInput::make('order_no')->label('Urutan')->numeric()->minValue(1)->required()
                    ->default(fn () => ((int) $this->getOwnerRecord()->sections()->max('order_no')) + 1)
                    ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->where('test_version_id', $this->getOwnerRecord()->getKey())),
                TextInput::make('duration_min')->label('Durasi (menit)')->numeric()->minValue(1)->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('skill')
            ->defaultSort('order_no')
            ->columns([
                TextColumn::make('order_no')->label('Urutkan'),
                TextColumn::make('skill')->label('Bagian')->badge(),
                TextColumn::make('duration_min')->label('Durasi (menit)'),
            ])
            ->filters([

            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public function isReadOnly(): bool
    {
        return $this->getOwnerRecord()->isContentLocked();
    }
}
