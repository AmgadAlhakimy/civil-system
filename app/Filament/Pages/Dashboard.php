<?php

namespace App\Filament\Pages;

use Filament\Facades\Filament;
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

    public static function canAccess(): bool
    {
        return auth()->check();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('access_dashboard') ?? false;
    }

    public function mount(): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        if ($user->can('access_dashboard')) {
            return;
        }

        foreach (Filament::getResources() as $resource) {
            if ($resource::canViewAny() && $resource::hasPage('index')) {
                $this->redirect($resource::getUrl('index'));
                return;
            }
        }

        abort(403, 'لا تملك صلاحية الوصول إلى أي قسم في النظام.');
    }
}
