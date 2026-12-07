<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('بيانات المستخدم')
                    ->description('المعلومات الأساسية للمستخدم')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Select::make('account_type')
                            ->label('نوع المستخدم')
                            ->placeholder('اختر نوع المستخدم')
                            ->options([
                                'employee' => 'موظف',
                                'external' => 'جهة خاصة',
                            ])
                            ->required()
                            ->live()
                            ->native(false)
                            ->validationMessages([
                                'required' => 'يرجى اختيار نوع المستخدم',
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('اسم المستخدم')
                                    ->placeholder('مثال: Amjad')
                                    ->required()
                                    ->minLength(3)
                                    ->maxLength(50)
                                    ->regex('/^[A-Za-z][A-Za-z0-9_]*$/')
                                    ->unique(ignoreRecord: true)
                                    ->autocomplete('username')
                                    ->validationMessages([
                                        'required' => 'حقل اسم المستخدم مطلوب',
                                        'min' => 'يجب ألا يقل اسم المستخدم عن 3 أحرف',
                                        'max' => 'يجب ألا يزيد اسم المستخدم عن 50 حرفًا',
                                        'regex' => 'اسم المستخدم يجب أن يبدأ بحرف إنجليزي ويحتوي على أحرف إنجليزية وأرقام وشرطة سفلية (_) فقط مثل (Amjad_Hakimi)',
                                        'unique' => 'اسم المستخدم مستخدم مسبقاً',
                                    ]),

                                TextInput::make('full_name')
                                    ->label('الاسم الكامل')
                                    ->placeholder('اسمك باللغة العربية')
                                    ->required()
                                    ->minLength(10)
                                    ->maxLength(255)
                                    ->rules([
                                        'string',
                                        'regex:/^[\p{Arabic}\s]+$/u',
                                    ])
                                    ->validationMessages([
                                        'required' => 'حقل الاسم الكامل مطلوب',
                                        'min' => 'يجب ألا يقل الاسم الكامل عن 10 أحرف',
                                        'max' => 'يجب ألا يزيد الاسم الكامل عن 255 حرفًا',
                                        'regex' => 'يجب أن يحتوي الاسم الكامل على حروف عربية ومسافات فقط',
                                    ]),

                                TextInput::make('email')
                                    ->label('البريد الإلكتروني')
                                    ->placeholder('مثال: ahmed@example.com')
                                    ->email()
                                    ->required()
                                    ->default(null)
                                    ->autocomplete('off')
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->validationMessages([
                                        'required' => 'حقل البريد الإلكتروني مطلوب',
                                        'email' => 'صيغة البريد الإلكتروني غير صحيحة',
                                        'max' => 'يجب ألا يزيد البريد الإلكتروني عن 255 حرفًا',
                                        'unique' => 'البريد الإلكتروني مستخدم مسبقاً',
                                    ]),

                                TextInput::make('phone')
                                    ->label('رقم الهاتف')
                                    ->placeholder('مثال: 771234567')
                                    ->required()
                                    ->minLength(9)
                                    ->maxLength(9)
                                    ->unique(ignoreRecord: true)
                                    ->rules([
                                        'digits:9',
                                        'regex:/^7[0-9]{8}$/',
                                    ])
                                    ->inputMode('numeric')
                                    ->validationMessages([
                                        'required' => 'حقل رقم الهاتف مطلوب',
                                        'digits' => 'يجب أن يتكون رقم الهاتف من 9 أرقام',
                                        'regex' => 'رقم الهاتف غير صالح، يجب أن يبدأ بـ 7 ويتكون من 9 أرقام',
                                        'min' => 'يجب أن يتكون رقم الهاتف من 9 أرقام',
                                        'max' => 'يجب أن يتكون رقم الهاتف من 9 أرقام',
                                        'unique' => 'رقم الهاتف هذا مستخدم مسبقاً',
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('بيانات العمل')
                    ->description('الفرع والدور وحالة المستخدم')
                    ->icon('heroicon-o-building-office')
                    ->schema([
                        Grid::make()
                            ->columns(
                                fn ($get): int => $get('account_type') === 'employee' ? 3 : 2
                            )
                            ->schema([
                                Select::make('branch_id')
                                    ->label('الفرع')
                                    ->placeholder('اختر الفرع')
                                    ->relationship(
                                        'branch',
                                        'name',
                                        modifyQueryUsing: function ($query, $record) {
                                            $query->where(function ($query) use ($record) {
                                                $query->where('is_active', true);

                                                if ($record?->branch_id) {
                                                    $query->orWhere('id', $record->branch_id);
                                                }
                                            });
                                        }
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(
                                        fn ($get): bool => $get('account_type') === 'employee'
                                    )
                                    ->visible(
                                        fn ($get): bool => $get('account_type') === 'employee'
                                    )
                                    ->dehydrated(
                                        fn ($get): bool => $get('account_type') === 'employee'
                                    )
                                    ->native(false)
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الفرع',
                                    ]),


                                Select::make('roles')
                                    ->label('الدور')
                                    ->placeholder('اختر صلاحية المستخدم')
                                    ->relationship(
                                        'roles',
                                        'name',
                                        modifyQueryUsing: function ($query, $get) {
                                            if ($get('account_type') === 'external') {
                                                return $query->where('name', 'جهة خاصة')
                                                    ->where('guard_name', 'web');
                                            }

                                            return $query->where('name', '!=', 'جهة خاصة');
                                        }
                                    )
                                    ->multiple()
                                    ->preload()
                                    ->searchable()
                                    ->required()
                                    ->native(false)
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار دور المستخدم',
                                    ]),

                                Fieldset::make('حالة الحساب')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('حساب المستخدم نشط')
                                            ->default(true)
                                            ->onColor('success')
                                            ->offColor('danger')
                                            ->onIcon('heroicon-m-check')
                                            ->offIcon('heroicon-m-x-mark')
                                            ->inline(),
                                    ])
                                    ->columns(1),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('الأمان')
                    ->description('إعداد كلمة المرور الخاصة بالمستخدم')
                    ->icon('heroicon-o-lock-closed')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('password')
                                    ->label('كلمة المرور')
                                    ->placeholder('أدخل كلمة المرور')
                                    ->password()
                                    ->revealable()
                                    ->default(null)
                                    ->autocomplete('new-password')
                                    ->required(
                                        fn (string $operation): bool => $operation === 'create'
                                    )
                                    ->dehydrated(
                                        fn (?string $state): bool => filled($state)
                                    )
                                    ->minLength(8)
                                    ->same('password_confirmation')
                                    ->validationMessages([
                                        'required' => 'حقل كلمة المرور مطلوب',
                                        'min' => 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل',
                                        'same' => 'كلمة المرور وتأكيدها غير متطابقين',
                                    ]),

                                TextInput::make('password_confirmation')
                                    ->label('تأكيد كلمة المرور')
                                    ->placeholder('أعد إدخال كلمة المرور')
                                    ->password()
                                    ->revealable()
                                    ->default(null)
                                    ->autocomplete('new-password')
                                    ->required(
                                        fn (string $operation): bool => $operation === 'create'
                                    )
                                    ->dehydrated(false)
                                    ->same('password')
                                    ->validationMessages([
                                        'required' => 'حقل تأكيد كلمة المرور مطلوب',
                                        'same' => 'كلمة المرور وتأكيدها غير متطابقين',
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('الصورة الشخصية')
                    ->description('الصورة الشخصية للمستخدم')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        FileUpload::make('profile_photo')
                            ->label('الصورة الشخصية')
                            ->placeholder('اختر صورة شخصية')
                            ->image()
                            ->disk('public')
                            ->directory('users/profile-photos')
                            ->visibility('public')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->imagePreviewHeight('200')
                            ->maxSize(5120)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
