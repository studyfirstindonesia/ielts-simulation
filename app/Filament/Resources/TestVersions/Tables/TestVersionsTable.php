<?php

namespace App\Filament\Resources\TestVersions\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TestVersionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable(),
                TextColumn::make('kind')->label('Jenis')->badge(),
                TextColumn::make('access')->label('Akses')->badge(),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('sections_count')->label('Section')->counts('sections'),
            ]);
    }
}
