<?php

namespace App\Filament\Resources\QuestionGroups\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rules\Unique;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Daftar soal';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return auth()->user()?->role === 'super_admin' && parent::canViewForRecord($ownerRecord, $pageClass);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')->label('Tipe soal')
                ->options([
                    'mcq' => 'Pilihan ganda',
                    'fill' => 'Isian',
                ])
                ->default('mcq')
                ->required()
                ->live()
                ->afterStateUpdated(function (?string $state, Set $set): void {
                    if ($state === 'fill') {
                        $set('options', null);
                        $set('mcq_answer', null);

                        return;
                    }

                    $set('options', self::defaultMcqOptions());
                })
                ->columnSpanFull(),
            Textarea::make('body')->label('Teks soal')
                ->helperText(fn (Get $get): ?string => $get('type') === 'fill'
                    ? 'Gunakan _____ untuk menandai bagian yang harus diisi.'
                    : null)
                ->required()
                ->rows(3)
                ->columnSpanFull(),
            Repeater::make('options')->label('Pilihan jawaban')
                ->schema([
                    TextInput::make('key')->label('Huruf')->required()->maxLength(2)->distinct(),
                    TextInput::make('text')->label('Teks pilihan')->required(),
                ])
                ->columns(2)
                ->default(self::defaultMcqOptions())
                ->minItems(2)
                ->maxItems(6)
                ->live()
                ->visible(fn (Get $get): bool => $get('type') === 'mcq')
                ->required(fn (Get $get): bool => $get('type') === 'mcq')
                ->columnSpanFull(),
            Select::make('mcq_answer')->label('Kunci jawaban (satu jawaban benar)')
                ->options(fn (Get $get): array => collect($get('options') ?? [])
                    ->filter(fn ($o) => filled($o['key'] ?? null))
                    ->mapWithKeys(fn ($o) => [$o['key'] => $o['key'].'. '.($o['text'] ?? '')])
                    ->all())
                ->visible(fn (Get $get): bool => $get('type') === 'mcq')
                ->required(fn (Get $get): bool => $get('type') === 'mcq'),
            Repeater::make('fill_answers')->label('Kunci jawaban teks yang diterima')
                ->schema([
                    TextInput::make('answer')
                        ->label('Jawaban benar')
                        ->hiddenLabel()
                        ->required(),
                ])
                ->default([['answer' => '']])
                ->minItems(1)
                ->addActionLabel('Tambah variasi jawaban')
                ->helperText('Tambahkan lebih dari satu jika ada variasi penulisan atau ejaan yang diterima.')
                ->visible(fn (Get $get): bool => $get('type') === 'fill')
                ->required(fn (Get $get): bool => $get('type') === 'fill')
                ->columnSpanFull(),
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
                TextColumn::make('type')->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mcq' => 'Pilihan ganda',
                        'fill' => 'Isian',
                        default => $state,
                    }),
                TextColumn::make('body')->label('Soal')->limit(60),
                TextColumn::make('kunci')->label('Kunci')
                    ->state(fn ($record): string => implode(', ', data_get($record->answer_key, 'answers', [])) ?: '-'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(fn (array $data): array => self::prepareQuestionPayload($data)),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data): array => self::hydrateQuestionForm($data))
                    ->mutateDataUsing(fn (array $data): array => self::prepareQuestionPayload($data)),
                DeleteAction::make(),
            ]);
    }

    public function isReadOnly(): bool
    {
        return $this->getOwnerRecord()->isContentLocked();
    }

    /**
     * @return array<int, array{key: string, text: string}>
     */
    private static function defaultMcqOptions(): array
    {
        return [
            ['key' => 'A', 'text' => ''],
            ['key' => 'B', 'text' => ''],
            ['key' => 'C', 'text' => ''],
            ['key' => 'D', 'text' => ''],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function hydrateQuestionForm(array $data): array
    {
        $answers = data_get($data, 'answer_key.answers', []);

        if (($data['type'] ?? 'mcq') === 'fill') {
            $data['fill_answers'] = $answers !== []
                ? array_map(fn ($value): array => ['answer' => (string) $value], array_values($answers))
                : [['answer' => '']];
            $data['mcq_answer'] = null;

            return $data;
        }

        $data['mcq_answer'] = $answers[0] ?? null;
        $data['fill_answers'] = [['answer' => '']];

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function prepareQuestionPayload(array $data): array
    {
        if (($data['type'] ?? 'mcq') === 'fill') {
            $answers = array_values(array_filter(
                array_map(
                    fn ($item): string => trim((string) data_get($item, 'answer', '')),
                    $data['fill_answers'] ?? []
                ),
                fn (string $value): bool => $value !== ''
            ));

            $data['options'] = null;
            $data['answer_key'] = ['answers' => $answers];
        } else {
            $answer = $data['mcq_answer'] ?? null;
            $data['answer_key'] = ['answers' => filled($answer) ? [$answer] : []];
        }

        unset($data['mcq_answer'], $data['fill_answers']);

        return $data;
    }
}
