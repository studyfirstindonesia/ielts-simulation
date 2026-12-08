<?php

namespace App\Filament\Resources\TestVersions\Schemas;

use App\Models\TestVersion;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TestVersionForm
{
    public static function configure(Schema $schema): Schema
    {
        $locked = fn (?TestVersion $record): bool => (bool) $record?->isContentLocked();

        return $schema->components([
            TextInput::make('title')->label('Judul tes')->required()->maxLength(200)->disabled($locked),
            Select::make('kind')->label('Jenis')
                ->options(['mini' => 'Mini practice', 'full' => 'Full simulation'])
                ->default('mini')->required()->disabled($locked),
            Select::make('access')->label('Akses')
                ->options(['free' => 'Gratis', 'paid' => 'Berbayar'])
                ->default('free')->required()->disabled($locked),
            Select::make('status')->label('Status')
                ->options(['draft' => 'Draft', 'published' => 'Published', 'retired' => 'Retired'])
                ->default('draft')->disabled()->dehydrated(),
        ]);
    }
}
