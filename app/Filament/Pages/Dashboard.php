<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Panel;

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

    // Any logged-in user can open the URL, so the 403 page never appears
    public static function canAccess(): bool
    {
        return auth()->check();
    }

    // The sidebar item shows only for users with the permission
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('access_dashboard') ?? false;
    }

    // Users without the permission are sent to another page
    public function mount(): void
    {
        if (! auth()->user()->can('access_dashboard')) {
            $this->redirect(\App\Filament\Resources\Citizens\CitizenResource::getUrl('index'));
        }
    }
}
