<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

abstract class CmsPage extends Page
{
    protected static ?string $permission = null;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return true;
        }

        return static::$permission !== null
            && $user->hasCmsPermission(static::$permission);
    }
}
