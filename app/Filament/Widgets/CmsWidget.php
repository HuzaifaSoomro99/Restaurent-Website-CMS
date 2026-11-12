<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

abstract class CmsWidget extends Widget
{
    protected static ?string $permission = null;

    public static function canView(): bool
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
