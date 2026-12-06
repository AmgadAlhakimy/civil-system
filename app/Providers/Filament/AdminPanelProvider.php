<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\ChangePassword;
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\BranchesOverview;
use App\Filament\Widgets\RecentActivities;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TodayStats;
use App\Filament\Widgets\TransactionsChart;
use App\Http\Middleware\EnsureActiveUserAndBranch;
use App\Http\Middleware\EnsurePasswordChange;
use App\Services\SettingService;
use App\Support\Themes;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $settings = app(SettingService::class);

        $logo = $settings->get('brand_logo');
        $systemName = $settings->get('system_name', 'السجل المدني');
        $name = e($systemName);

        return $panel
            ->default()
            ->id('admin')
            ->path('dashboard')
            ->darkMode(false)
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->brandName($systemName)
            ->brandLogo(new HtmlString(
                '<div id="civil-brand-container" style="display:flex; align-items:center; gap:8px;">'
                . ($logo
                    ? '<img src="' . e(Storage::disk('public')->url($logo)) . '" style="height:2.5rem; object-fit:contain;">'
                    : '')
                . '<span class="text-xl font-bold tracking-tight text-gray-950 dark:text-white">'
                . $name
                . '</span>'
                . '</div>'
            ))
            ->brandLogoHeight('2.5rem')
            ->favicon(
                $logo
                    ? Storage::disk('public')->url($logo)
                    : asset('favicon.ico')
            )
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->renderHook(
                'panels::head.end',
                fn (): string => view('filament.theme')->render(),
            )
            ->renderHook(
                'panels::body.end',
                fn (): string => <<<'HTML'
<script>
function disableHtmlValidation() {
    document.querySelectorAll('form').forEach(function (form) {
        form.setAttribute('novalidate', 'novalidate');
    });
}

document.addEventListener('DOMContentLoaded', disableHtmlValidation);

document.addEventListener('livewire:navigated', disableHtmlValidation);

document.addEventListener('livewire:init', function () {
    disableHtmlValidation();

    Livewire.hook('morph.updated', function () {
        disableHtmlValidation();
    });
});

window.addEventListener('civil-brand-updated', function (event) {
    const container = document.getElementById('civil-brand-container');

    if (!container) {
        return;
    }

    container.replaceChildren();

    if (event.detail.logoUrl) {
        const img = document.createElement('img');

        img.src = event.detail.logoUrl;
        img.style.height = '2.5rem';
        img.style.objectFit = 'contain';

        container.appendChild(img);
    }

    const span = document.createElement('span');

    span.className = 'text-xl font-bold tracking-tight text-gray-950 dark:text-white';
    span.textContent = event.detail.systemName || 'السجل المدني';

    container.appendChild(span);
});
</script>
HTML
            )
            ->colors(Themes::get('cyan')['colors'])
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('240px')
            ->globalSearch()
            ->navigationGroups([
                'السجل المدني',
                'خدمات الجوازات',
                'الخدمات والمعاملات',
                'الإدارة الجغرافية',
                'التقارير والرقابة',
                'إدارة النظام',
            ])
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\\Filament\\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\\Filament\\Pages'
            )
            ->pages([
                Dashboard::class,
                ChangePassword::class,
            ])
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\\Filament\\Widgets'
            )
            ->widgets([
                StatsOverview::class,
                TodayStats::class,
                TransactionsChart::class,
                BranchesOverview::class,
                RecentActivities::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsurePasswordChange::class,
                EnsureActiveUserAndBranch::class,
            ]);
    }
}
