<?php

namespace App\Filament\Pages;

use App\Services\SettingService;
use App\Support\Themes;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;

class Settings extends Page
{
    protected string $view = 'filament.pages.settings';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

    public static function getNavigationGroup(): ?string
    {
        return 'إدارة النظام';
    }

    public static function getNavigationLabel(): string
    {
        return 'الإعدادات';
    }

    public function getTitle(): string
    {
        return 'الإعدادات';
    }

    public function mount(): void
    {
        $settings = app(SettingService::class);

        $themeName = request()->cookie('civil-system-theme', 'cyan');

        if (! array_key_exists($themeName, Themes::all())) {
            $themeName = 'cyan';
        }

        $appearanceMode = request()->cookie(
            'civil-system-appearance',
            'light'
        );

        if (! in_array($appearanceMode, ['light', 'dark'], true)) {
            $appearanceMode = 'light';
        }

        $sidebarState = request()->cookie(
            'civil-system-sidebar',
            'expanded'
        );

        if (! in_array($sidebarState, ['expanded', 'collapsed'], true)) {
            $sidebarState = 'expanded';
        }

        $density = request()->cookie(
            'civil-system-density',
            'comfortable'
        );

        if (! in_array($density, ['comfortable', 'compact'], true)) {
            $density = 'comfortable';
        }

        $this->form->fill([
            'system_name' => $settings->get(
                'system_name',
                'السجل المدني'
            ),

            'organization_name' => $settings->get(
                'organization_name',
                ''
            ),

            'brand_logo' => $settings->get('brand_logo'),

            'timezone' => $settings->get(
                'timezone',
                'Asia/Aden'
            ),

            'theme' => $themeName,

            'appearance_mode' => $appearanceMode,

            'sidebar_state' => $sidebarState,

            'density' => $density,

            'automatic_backup_enabled' => filter_var(
                $settings->get(
                    'automatic_backup_enabled',
                    true
                ),
                FILTER_VALIDATE_BOOLEAN
            ),

            'automatic_backup_frequency' => $settings->get(
                'automatic_backup_frequency',
                'daily'
            ),

            'automatic_backup_time' => $settings->get(
                'automatic_backup_time',
                '03:00'
            ),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('الإعدادات الشخصية')
                    ->description(
                        'تفضيلات المظهر والواجهة الخاصة بحسابك الحالي، وتحفظ في هذا المتصفح فقط'
                    )
                    ->icon('heroicon-o-paint-brush')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('theme')
                                    ->label('لون النظام')
                                    ->options(
                                        collect(Themes::all())
                                            ->mapWithKeys(
                                                function (
                                                    array $theme,
                                                    string $key
                                                ): array {
                                                    $name =
                                                        $theme['name'] ?? $key;

                                                    $primary =
                                                        $theme['css']['primary']
                                                        ?? '#0891b2';

                                                    return [
                                                        $key =>
                                                            "<div class=\"flex items-center gap-3\">
                                                                <span
                                                                    class=\"w-7 h-7 rounded-full ring-2 ring-white shadow-sm\"
                                                                    style=\"background-color: {$primary}\"
                                                                ></span>
                                                                <span>{$name}</span>
                                                            </div>",
                                                    ];
                                                }
                                            )
                                            ->toArray()
                                    )
                                    ->allowHtml()
                                    ->prefixIcon('heroicon-o-swatch')
                                    ->default('cyan')
                                    ->required()
                                    ->native(false),

                                Select::make('appearance_mode')
                                    ->label('وضع العرض')
                                    ->options([
                                        'light' => 'الوضع النهاري',
                                        'dark' => 'الوضع الليلي',
                                    ])
                                    ->prefixIcon('heroicon-o-moon')
                                    ->default('light')
                                    ->required()
                                    ->native(false),

                                Select::make('sidebar_state')
                                    ->label('القائمة الجانبية')
                                    ->options([
                                        'expanded' => 'مفتوحة',
                                        'collapsed' => 'مطوية',
                                    ])
                                    ->prefixIcon('heroicon-o-rectangle-stack')
                                    ->default('expanded')
                                    ->required()
                                    ->native(false),

                                Select::make('density')
                                    ->label('كثافة العرض')
                                    ->options([
                                        'comfortable' => 'مريحة',
                                        'compact' => 'مضغوطة',
                                    ])
                                    ->prefixIcon('heroicon-o-squares-2x2')
                                    ->default('comfortable')
                                    ->required()
                                    ->native(false),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('الإعدادات العامة')
                    ->description(
                        'المعلومات الأساسية والإعدادات المشتركة لجميع مستخدمي النظام'
                    )
                    ->visible(
                        fn (): bool =>
                            auth()->user()?->can('settings.general') ?? false
                    )
                    ->icon('heroicon-o-cog-6-tooth')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('system_name')
                                    ->label('اسم النظام')
                                    ->placeholder('مثال: السجل المدني')
                                    ->prefixIcon(
                                        'heroicon-o-building-office-2'
                                    )
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->validationMessages([
                                        'required' =>
                                            'حقل اسم النظام مطلوب',
                                        'min' =>
                                            'يجب ألا يقل اسم النظام عن 3 أحرف',
                                        'max' =>
                                            'يجب ألا يتجاوز اسم النظام 255 حرفًا',
                                    ]),

                                TextInput::make('organization_name')
                                    ->label('اسم الجهة')
                                    ->placeholder(
                                        'مثال: مصلحة الأحوال المدنية والسجل المدني'
                                    )
                                    ->prefixIcon(
                                        'heroicon-o-building-library'
                                    )
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(255)
                                    ->validationMessages([
                                        'required' =>
                                            'حقل اسم الجهة مطلوب',
                                        'min' =>
                                            'يجب ألا يقل اسم الجهة عن 3 أحرف',
                                        'max' =>
                                            'يجب ألا يتجاوز اسم الجهة 255 حرفًا',
                                    ]),

                                Select::make('timezone')
                                    ->label('المنطقة الزمنية')
                                    ->options([
                                        'Asia/Aden' =>
                                            'اليمن - صنعاء (Asia/Aden)',
                                        'Asia/Riyadh' =>
                                            'السعودية - الرياض (Asia/Riyadh)',
                                        'UTC' =>
                                            'التوقيت العالمي (UTC)',
                                    ])
                                    ->prefixIcon('heroicon-o-clock')
                                    ->default('Asia/Aden')
                                    ->searchable()
                                    ->required()
                                    ->native(false)
                                    ->validationMessages([
                                        'required' =>
                                            'يرجى اختيار المنطقة الزمنية',
                                    ]),
                            ]),

                        FileUpload::make('brand_logo')
                            ->label('شعار النظام')
                            ->image()
                            ->acceptedFileTypes([
                                'image/png',
                                'image/jpeg',
                                'image/webp',
                            ])
                            ->disk('public')
                            ->directory('branding')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->imagePreviewHeight('120')
                            ->nullable()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('إعدادات النسخ الاحتياطي')
                    ->description('إعدادات النسخ الاحتياطي التلقائي للنظام')
                    ->icon('heroicon-o-server-stack')
                    ->visible(
                        fn (): bool =>
                            auth()->user()?->can('settings.backup') ?? false
                    )
                    ->schema([
                        Toggle::make('automatic_backup_enabled')
                            ->label('تفعيل النسخ الاحتياطي التلقائي')
                            ->helperText(
                                'السماح للنظام بتنفيذ النسخ الاحتياطي تلقائيًا حسب الجدول المحدد.'
                            )
                            ->default(true)
                            ->live(),

                        Select::make('automatic_backup_frequency')
                            ->label('تكرار النسخ الاحتياطي')
                            ->options([
                                'daily' => 'يوميًا',
                                'weekly' => 'أسبوعيًا',
                                'monthly' => 'شهريًا',
                            ])
                            ->default('daily')
                            ->required()
                            ->native(false)
                            ->prefixIcon('heroicon-o-arrow-path'),

                        TimePicker::make('automatic_backup_time')
                            ->label('وقت التنفيذ')
                            ->default('03:00')
                            ->seconds(false)
                            ->required()
                            ->prefixIcon('heroicon-o-clock'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = app(SettingService::class);

        $user = auth()->user();

        if ($user?->can('settings.general')) {
            $oldLogo = $settings->get('brand_logo');
            $newLogo = $data['brand_logo'] ?? null;

            if ($oldLogo !== $newLogo) {
                $settings->set(
                    'brand_logo',
                    $newLogo,
                    'appearance',
                    'شعار النظام',
                    true
                );

                if ($oldLogo) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }

            $settings->set(
                'system_name',
                $data['system_name'],
                'general',
                'اسم النظام',
                true
            );

            $settings->set(
                'organization_name',
                $data['organization_name'],
                'general',
                'اسم الجهة',
                true
            );

            $settings->set(
                'timezone',
                $data['timezone'],
                'general',
                'المنطقة الزمنية'
            );

            $this->dispatch(
                'civil-brand-updated',
                logoUrl: $newLogo
                    ? Storage::disk('public')->url($newLogo)
                    : null,
                systemName: $data['system_name'],
            );
        }

        if ($user?->can('settings.backup')) {
            $settings->set(
                'automatic_backup_enabled',
                (bool) $data['automatic_backup_enabled'],
                'backup',
                'تفعيل النسخ الاحتياطي التلقائي'
            );

            $settings->set(
                'automatic_backup_frequency',
                $data['automatic_backup_frequency'],
                'backup',
                'تكرار النسخ الاحتياطي التلقائي'
            );

            $settings->set(
                'automatic_backup_time',
                $data['automatic_backup_time'],
                'backup',
                'وقت تنفيذ النسخ الاحتياطي التلقائي'
            );
        }

        $personalPreferences = [
            'theme' => $data['theme'],
            'appearance' => $data['appearance_mode'],
            'sidebar' => $data['sidebar_state'],
            'density' => $data['density'],
        ];

        Cookie::queue(cookie(
            'civil-system-theme',
            $personalPreferences['theme'],
            525600
        ));

        Cookie::queue(cookie(
            'civil-system-appearance',
            $personalPreferences['appearance'],
            525600
        ));

        Cookie::queue(cookie(
            'civil-system-sidebar',
            $personalPreferences['sidebar'],
            525600
        ));

        Cookie::queue(cookie(
            'civil-system-density',
            $personalPreferences['density'],
            525600
        ));

        $this->js(
            'localStorage.setItem("civil-system-theme", ' .
            json_encode($personalPreferences['theme']) .
            ');' .
            'localStorage.setItem("civil-system-appearance", ' .
            json_encode($personalPreferences['appearance']) .
            ');' .
            'localStorage.setItem("civil-system-sidebar", ' .
            json_encode($personalPreferences['sidebar']) .
            ');' .
            'localStorage.setItem("civil-system-density", ' .
            json_encode($personalPreferences['density']) .
            ');' .
            'window.applyCivilTheme?.(' .
            json_encode($personalPreferences['theme']) .
            ');' .
            'window.applyCivilPreferences?.(' .
            json_encode($personalPreferences) .
            ');'
        );

        Notification::make()
            ->title('تم حفظ الإعدادات بنجاح')
            ->body('تم تطبيق الإعدادات الجديدة بنجاح.')
            ->success()
            ->send();
    }
}
