<?php

namespace App\Filament\Resources\QuestionGroups\Schemas;

use App\Models\QuestionGroup;
use App\Models\TestSection;
use App\Models\TestVersion;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class QuestionGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->disabled(fn (?QuestionGroup $record): bool => (bool) $record?->isContentLocked())
                    ->schema([

                        Select::make('test_section_id')->label('Tes dan section')
                            ->options(fn () => TestSection::with('testVersion')
                                ->whereHas('testVersion', fn ($query) => $query->where('status', 'draft')->whereDoesntHave('attempts'))
                                ->where('skill', 'reading')->get()
                                ->mapWithKeys(fn ($s) => [$s->id => $s->testVersion->title.' - Reading'])
                                ->all())
                            ->searchable()->live()->required()
                            ->rules([Rule::exists('test_sections', 'id')->where(fn (Builder $query): Builder => $query
                                ->whereIn('test_version_id', TestVersion::query()->select('id')
                                    ->where('status', 'draft')->whereDoesntHave('attempts')))]),
                        Select::make('passage_id')->label('Passage')
                            ->relationship('passage', 'title')
                            ->searchable()->preload()->required()
                            ->createOptionForm([
                                TextInput::make('title')->label('Judul')->required()->maxLength(200),
                                Textarea::make('content')->label('Isi teks')->required()->rows(10),
                                TextInput::make('source')->label('Sumber / lisensi')->maxLength(255),
                            ]),
                        Textarea::make('instruction')->label('Petunjuk pengerjaan')->rows(2)->columnSpanFull(),
                        TextInput::make('order_no')->label('Urutan grup')->numeric()->minValue(1)->required()
                            ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('test_section_id', $get('test_section_id'))),
                    ]),
            ]);
    }
}
