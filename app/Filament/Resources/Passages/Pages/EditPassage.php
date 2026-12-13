<?php

namespace App\Filament\Resources\Passages\Pages;

use App\Filament\Resources\Passages\PassageResource;
use App\Models\Passage;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditPassage extends EditRecord
{
    protected static string $resource = PassageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, Passage $record) {
                    if ($record->questionGroups()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('Passage tidak bisa dihapus')
                            ->body('Passage ini masih digunakan oleh satu atau lebih Grup Soal.')
                            ->send();

                        $action->cancel();
                    }
                }),
        ];
    }
}
