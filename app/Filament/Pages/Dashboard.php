<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Panel;
use Spatie\Permission\Models\Permission;

class Dashboard extends Page
{
    protected static ?string $title = 'لوحة المعلومات';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'لوحة المعلومات';

    protected string $view = 'filament.pages.dashboard';

    public static function getSlug(?Panel $panel = null): string
    {
        return '/';
    }

    public function getHeading(): string
    {
        $user = auth()->user();

        return 'مرحبًا بك، ' . ($user?->full_name ?? $user?->name);
    }

    public function getSubheading(): ?string
    {
        return 'نظرة عامة على نظام السجل المدني';
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        if ($user === null) {
            return false;
        }

        $permissionExists = Permission::query()
            ->where('name', 'access_dashboard')
            ->where('guard_name', 'web')
            ->exists();

        if (! $permissionExists) {
            return false;
        }

        return $user->hasPermissionTo('access_dashboard', 'web');
    }
}
