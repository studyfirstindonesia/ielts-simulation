<?php

namespace App\Filament\Concerns;

trait OnlySuperAdmin
{
    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'super_admin';
    }
}
