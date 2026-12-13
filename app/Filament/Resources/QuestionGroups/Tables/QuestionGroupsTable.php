<?php

namespace App\Filament\Resources\QuestionGroups\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuestionGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('testSection.testVersion.title')->label('Tes')->searchable(),
                TextColumn::make('passage.title')->label('Passage'),
                TextColumn::make('order_no')->label('Urutan grup')->sortable(),
                TextColumn::make('questions_count')->label('Jumlah soal')->counts('questions'),
            ]);
    }
}
