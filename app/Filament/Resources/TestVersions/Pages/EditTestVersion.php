<?php

namespace App\Filament\Resources\TestVersions\Pages;

use App\Filament\Resources\TestVersions\TestVersionResource;
use DomainException;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

class EditTestVersion extends EditRecord
{
    protected static string $resource = TestVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('publish')
                ->label('Terbitkan')
                ->icon('heroicon-o-check-badge')
                ->color('success')
                ->visible(fn () => $this->getRecord()->status === 'draft')
                ->requiresConfirmation()
                ->action(fn () => $this->changeStatus('published', 'Tes berhasil diterbitkan')),

            Action::make('unpublish')
                ->label('Tarik ke draft')
                ->color('gray')
                ->visible(fn () => $this->getRecord()->status === 'published' && ! $this->getRecord()->hasAttempts())
                ->requiresConfirmation()
                ->action(fn () => $this->changeStatus('draft', 'Tes dikembalikan ke draft')),

            Action::make('retire')
                ->label('Arsipkan (retired)')
                ->color('warning')
                ->visible(fn () => $this->getRecord()->status === 'published')
                ->requiresConfirmation()
                ->modalDescription('Tes tidak bisa dipilih student lagi. Attempt yang sudah ada tetap tersimpan.')
                ->action(fn () => $this->changeStatus('retired', 'Tes diarsipkan')),

            Action::make('duplicate')
                ->label('Duplikat jadi draft baru')
                ->icon('heroicon-o-document-duplicate')
                ->requiresConfirmation()
                ->action(function () {
                    $copy = $this->getRecord()->duplicate();

                    Notification::make()->title('Salinan draft berhasil dibuat')->success()->send();
                    $this->redirect(TestVersionResource::getUrl('edit', ['record' => $copy]));
                }),

            DeleteAction::make()
                ->visible(fn (): bool => $this->getRecord()->deletionBlockedReason() === null),
        ];
    }

    private function changeStatus(string $status, string $successTitle): void
    {
        try {
            $this->getRecord()->update(['status' => $status]);
        } catch (ValidationException $e) {
            Notification::make()
                ->title('Tes belum bisa diterbitkan')
                ->body(new HtmlString(
                    collect($e->errors()['status'] ?? [])->map(fn ($p) => '• '.e($p))->implode('<br>')
                ))
                ->danger()
                ->persistent()
                ->send();

            return;
        } catch (DomainException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        Notification::make()->title($successTitle)->success()->send();
        $this->redirect(TestVersionResource::getUrl('edit', ['record' => $this->getRecord()]));
    }
}
