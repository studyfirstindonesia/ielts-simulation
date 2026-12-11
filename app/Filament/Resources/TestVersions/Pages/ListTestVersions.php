<?php

namespace App\Filament\Resources\TestVersions\Pages;

use App\Filament\Resources\TestVersions\TestVersionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestVersions extends ListRecords
{
    protected static string $resource = TestVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
