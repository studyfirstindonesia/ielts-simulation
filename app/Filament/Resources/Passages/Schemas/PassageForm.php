<?php

namespace App\Filament\Resources\Passages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PassageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Judul')->required()->maxLength(200),
                Textarea::make('content')->label('Isi teks')->required()->rows(14)->columnSpanFull(),
                TextInput::make('source')->label('Sumber / lisensi')->maxLength(255),
            ]);
    }
}
