<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;

abstract class CmsResource extends Resource
{
    protected static function getCmsPermissionPrefix(): ?string
    {
        $model = class_basename(static::getModel());

        return match ($model) {
            'Page' => 'pages',
            'MenuCategory', 'MenuItem' => 'menus',
            'Gallery' => 'gallery',
            'Reservation' => 'reservations',
            'ContactMessage' => 'contacts',
            'Media', 'MediaItem' => 'media',
            'User' => 'users',
            'Setting', 'OpeningHour' => 'settings',
            default => null,
        };
    }

    protected static function hasCmsAccess(string $action): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasRole('Admin')) {
            return true;
        }

        $prefix = static::getCmsPermissionPrefix();

        if (! $prefix) {
            return false;
        }

        $permission = match ($prefix) {
            'gallery' => $action === 'view'
                ? 'view_gallery'
                : 'manage_gallery',

            'reservations' => $action === 'view'
                ? 'view_reservations'
                : 'manage_reservations',

            'contacts' => $action === 'view'
                ? 'view_contacts'
                : 'manage_contacts',

            'media' => $action === 'view'
                ? 'view_media'
                : 'manage_media',

            'users' => $action === 'view'
                ? 'view_users'
                : 'manage_users',

            'settings' => 'manage_settings',

            default => $action . '_' . $prefix,
        };

        return $user->can($permission);
    }

    public static function canViewAny(): bool
    {
        return static::hasCmsAccess('view');
    }

    public static function canCreate(): bool
    {
        return static::hasCmsAccess('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::hasCmsAccess('edit');
    }

    public static function canDelete(Model $record): bool
    {
        return static::hasCmsAccess('delete');
    }

    public static function canDeleteAny(): bool
    {
        return static::hasCmsAccess('delete');
    }

    public static function canReorder(): bool
    {
        return static::hasCmsAccess('edit');
    }
}
