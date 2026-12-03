<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Str;

class Login extends BaseLogin
{
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()
            ->mutateStateForValidationUsing(fn (mixed $state): mixed => is_string($state) ? Str::lower(trim($state)) : $state)
            ->dehydrateStateUsing(fn (mixed $state): mixed => is_string($state) ? Str::lower(trim($state)) : $state);
    }

    protected function getRememberFormComponent(): Component
    {
        return parent::getRememberFormComponent()->hidden()->dehydrated(false);
    }
}
