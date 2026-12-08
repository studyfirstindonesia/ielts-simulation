<?php

namespace App\Filament\Resources\QuestionGroups\Pages;

use App\Filament\Resources\QuestionGroups\QuestionGroupResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditQuestionGroup extends EditRecord
{
    protected static string $resource = QuestionGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
