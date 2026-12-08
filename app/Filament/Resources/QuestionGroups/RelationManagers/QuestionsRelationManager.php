<?php

namespace App\Filament\Resources\QuestionGroups\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Soal pilihan ganda';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Hidden::make('type')->default('mcq'),
            Textarea::make('body')->label('Teks soal')->required()->rows(3)->columnSpanFull(),
            Repeater::make('options')->label('Pilihan jawaban')
                ->schema([
                    TextInput::make('key')->label('Huruf')->required()->maxLength(2)->distinct(),
                    TextInput::make('text')->label('Teks pilihan')->required(),
                ])
                ->columns(2)
                ->default([
                    ['key' => 'A', 'text' => ''],
                    ['key' => 'B', 'text' => ''],
                    ['key' => 'C', 'text' => ''],
                    ['key' => 'D', 'text' => ''],
                ])
                ->minItems(2)->maxItems(6)->live()->columnSpanFull(),
            Select::make('answer_key.answers.0')->label('Kunci jawaban (satu jawaban benar)')
                ->options(fn (Get $get): array => collect($get('options') ?? [])
                    ->filter(fn ($o) => filled($o['key'] ?? null))
                    ->mapWithKeys(fn ($o) => [$o['key'] => $o['key'].'. '.($o['text'] ?? '')])
                    ->all())
                ->required(),
            Textarea::make('explanation')->label('Pembahasan')->rows(2)->columnSpanFull(),
            TextInput::make('order_no')->label('Urutan soal')->numeric()->minValue(1)->required()
                ->default(fn () => ((int) $this->getOwnerRecord()->questions()->max('order_no')) + 1)
                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule) => $rule->where('question_group_id', $this->getOwnerRecord()->getKey())),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('body')
            ->defaultSort('order_no')
            ->columns([
                TextColumn::make('order_no')->label('No.'),
                TextColumn::make('body')->label('Soal')->limit(60),
                TextColumn::make('kunci')->label('Kunci')
                    ->state(fn ($record) => $record->answer_key['answers'][0] ?? '-'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public function isReadOnly(): bool
    {
        return $this->getOwnerRecord()->isContentLocked();
    }
}
