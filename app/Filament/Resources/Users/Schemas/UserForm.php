<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use App\Rules\PasswordByteLength;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(100),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->mutateStateForValidationUsing(fn (mixed $state): mixed => is_string($state) ? Str::lower(trim($state)) : $state)
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('No. HP')
                    ->tel()
                    ->required()
                    ->maxLength(20),
                Select::make('role')
                    ->label('Role')
                    ->options(fn (?User $record): array => $record?->role === 'super_admin' ? [
                        'super_admin' => 'Super Admin',
                    ] : [
                        'lead' => 'Lead',
                        'student' => 'Student',
                        'evaluator' => 'Evaluator',
                        'admin' => 'Admin',
                        'super_admin' => 'Super Admin',
                    ])
                    ->default('student')
                    ->live()
                    ->required(),
                DateTimePicker::make('email_verified_at')
                    ->label('Email Terverifikasi Pada'),
                DateTimePicker::make('consented_at')
                    ->label('Persetujuan Pada')
                    ->required(fn (Get $get): bool => $get('role') === 'lead'),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->afterStateHydrated(function (TextInput $component): void {
                        $component->state(null);
                    })
                    ->required(fn (Get $get, ?User $record): bool => $get('role') !== 'lead' && blank($record?->password))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->rules([Password::defaults(), new PasswordByteLength])
                    ->minLength(12)
                    ->maxLength(72),
            ]);
    }
}
