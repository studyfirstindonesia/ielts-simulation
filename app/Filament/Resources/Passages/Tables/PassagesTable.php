<?php

namespace App\Filament\Resources\Passages\Tables;

use App\Models\Passage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PassagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->sortable(),
                TextColumn::make('source')->label('Sumber')->limit(40),
            ])
            ->recordActions([
                EditAction::make(),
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
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
