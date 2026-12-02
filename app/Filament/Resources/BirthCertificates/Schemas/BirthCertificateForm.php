<?php

namespace App\Filament\Resources\BirthCertificates\Schemas;

use App\Models\Citizen;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BirthCertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('بيانات شهادة الميلاد')
                    ->description('المعلومات الأساسية لشهادة الميلاد')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('child_id')
                                    ->label('الطفل')
                                    ->relationship(
                                        name: 'child',
                                        titleAttribute: 'first_name',
                                        modifyQueryUsing: fn ($query) => $query
                                            ->where('verification_status', 'approved')
                                            ->orderBy('first_name')
                                            ->orderBy('father_name')
                                            ->orderBy('middle_name')
                                            ->orderBy('last_name')
                                    )
                                    ->getOptionLabelFromRecordUsing(
                                        fn ($record) => collect([
                                            $record->first_name,
                                            $record->father_name,
                                            $record->middle_name,
                                            $record->last_name,
                                        ])
                                            ->filter()
                                            ->join(' ')
                                    )
                                    ->searchable([
                                        'first_name',
                                        'father_name',
                                        'middle_name',
                                        'last_name',
                                    ])
                                    ->searchPrompt('ابحث باسم الطفل')
                                    ->searchDebounce(500)
                                    ->optionsLimit(50)
                                    ->required()
                                    ->native(false)
                                    ->live()
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('father_id', null);
                                        $set('father_full_name', null);
                                    })
                                    ->disabled(
                                        fn (string $operation): bool => $operation === 'edit'
                                    )
                                    ->dehydrated()
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الطفل',
                                        'exists' => 'الطفل المحدد غير صالح',
                                    ]),

                                Select::make('branch_id')
                                    ->label('جهة الإصدار')
                                    ->relationship(
                                        name: 'branch',
                                        titleAttribute: 'name',
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false)
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الفرع المُصدِر للشهادة',
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('بيانات الوالدين')
                    ->description('يمكن اختيار الوالدين من المواطنين المسجلين أو إدخال أسمائهم يدوياً')
                    ->icon('heroicon-o-users')
                    ->schema([
                        // صف الأب: يتوزع تلقائياً حسب عدد الحقول الظاهرة للأب
                        Grid::make(6)
                            ->schema([
                                Select::make('father_id')
                                    ->label('الأب - من المواطنين المسجلين')
                                    ->options(function (Get $get): array {
                                        $childId = $get('child_id');

                                        if (blank($childId)) {
                                            return [];
                                        }

                                        $child = self::getChild($childId);

                                        if (
                                            ! $child ||
                                            blank($child->father_name) ||
                                            blank($child->middle_name)
                                        ) {
                                            return [];
                                        }

                                        return Citizen::query()
                                            ->where('verification_status', 'approved')
                                            ->where('gender', 'male')
                                            ->where('id', '!=', $child->id)
                                            ->where('first_name', trim($child->father_name))
                                            ->where('father_name', trim($child->middle_name))
                                            ->orderBy('middle_name')
                                            ->orderBy('last_name')
                                            ->get()
                                            ->mapWithKeys(fn ($citizen) => [
                                                $citizen->id => collect([
                                                    $citizen->first_name,
                                                    $citizen->father_name,
                                                    $citizen->middle_name,
                                                    $citizen->last_name,
                                                ])->filter()->join(' '),
                                            ])
                                            ->all();
                                    })
                                    ->searchable()
                                    ->searchPrompt('الأسماء المطابقة لاسم الأب')
                                    ->optionsLimit(50)
                                    ->visible(
                                        fn (Get $get): bool =>
                                            filled($get('child_id')) &&
                                            self::hasMatchingFather((string) $get('child_id'))
                                    )
                                    ->columnSpan(fn (Get $get): int => self::fatherFieldSpan($get))
                                    ->required(
                                        fn (Get $get): bool =>
                                            filled($get('child_id')) &&
                                            self::hasMatchingFather((string) $get('child_id'))
                                    )
                                    ->native(false)
                                    ->live()
                                    ->afterStateUpdated(
                                        fn (Set $set) => $set('father_full_name', null)
                                    )
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الأب أو إدخال اسمه يدوياً',
                                        'exists' => 'الأب المحدد غير صالح',
                                    ]),

                                TextInput::make('father_full_name')
                                    ->label('اسم الأب - إدخال يدوي')
                                    ->maxLength(255)
                                    ->visible(
                                        fn (Get $get): bool =>
                                            filled($get('child_id')) &&
                                            ! self::hasMatchingFather((string) $get('child_id'))
                                    )
                                    ->columnSpan(fn (Get $get): int => self::fatherFieldSpan($get))
                                    ->required(
                                        fn (Get $get): bool =>
                                            filled($get('child_id')) &&
                                            ! self::hasMatchingFather((string) $get('child_id'))
                                    )
                                    ->live()
                                    ->afterStateUpdated(
                                        fn (Set $set, ?string $state) => filled($state)
                                            ? $set('father_id', null)
                                            : null
                                    )
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الأب أو إدخال اسمه يدوياً',
                                    ]),
                            ]),

                        // صف الأم: حقلان = 3 لكل حقل (50%/50%)، 3 حقول = 2 لكل حقل (33.3%/33.3%/33.3%)
                        Grid::make(6)
                            ->schema([
                                Select::make('mother_id')
                                    ->label('الأم - من المواطنات المسجلات')
                                    ->relationship(
                                        name: 'mother',
                                        titleAttribute: 'first_name',
                                        modifyQueryUsing: function ($query, Get $get) {
                                            $childId = $get('child_id');

                                            $query
                                                ->where('verification_status', 'approved')
                                                ->where('gender', 'female');

                                            if ($childId) {
                                                $query->where('id', '!=', $childId);
                                            }

                                            return $query
                                                ->orderBy('first_name')
                                                ->orderBy('father_name')
                                                ->orderBy('middle_name')
                                                ->orderBy('last_name');
                                        },
                                    )
                                    ->getOptionLabelFromRecordUsing(
                                        fn ($record) => collect([
                                            $record->first_name,
                                            $record->father_name,
                                            $record->middle_name,
                                            $record->last_name,
                                        ])
                                            ->filter()
                                            ->join(' ')
                                    )
                                    ->searchable([
                                        'first_name',
                                        'father_name',
                                        'middle_name',
                                        'last_name',
                                    ])
                                    ->searchPrompt('ابحث باسم الأم')
                                    ->searchDebounce(500)
                                    ->optionsLimit(50)
                                    ->visible(fn (Get $get): bool => blank($get('mother_full_name')))
                                    ->columnSpan(fn (Get $get): int => self::motherFieldSpan($get))
                                    ->required(fn (Get $get): bool => blank($get('mother_full_name')))
                                    ->native(false)
                                    ->live()
                                    ->afterStateUpdated(
                                        fn (Set $set) => $set('mother_full_name', null)
                                    )
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الأم أو إدخال اسمها يدوياً',
                                        'exists' => 'الأم المحددة غير صالحة',
                                    ]),

                                TextInput::make('mother_full_name')
                                    ->label('اسم الأم - إدخال يدوي')
                                    ->maxLength(255)
                                    ->visible(fn (Get $get): bool => blank($get('mother_id')))
                                    ->columnSpan(fn (Get $get): int => self::motherFieldSpan($get))
                                    ->required(fn (Get $get): bool => blank($get('mother_id')))
                                    ->live()
                                    ->afterStateUpdated(
                                        fn (Set $set, ?string $state) => filled($state)
                                            ? $set('mother_id', null)
                                            : null
                                    )
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار الأم أو إدخال اسمها يدوياً',
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('صور بطاقات الشاهدين')
                    ->description('صور الوجه الأمامي والخلفي لبطاقتي الشاهدين')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('witness_1_front')
                                    ->label('الشاهد الأول - الوجه الأمامي')
                                    ->image()
                                    ->disk('public')
                                    ->directory('birth-certificates/witnesses')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/jpeg',
                                        'image/png',
                                    ])
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('150')
                                    ->required(fn (string $operation): bool => $operation === 'create'),

                                FileUpload::make('witness_1_back')
                                    ->label('الشاهد الأول - الوجه الخلفي')
                                    ->image()
                                    ->disk('public')
                                    ->directory('birth-certificates/witnesses')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/jpeg',
                                        'image/png',
                                    ])
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('150')
                                    ->required(fn (string $operation): bool => $operation === 'create'),

                                FileUpload::make('witness_2_front')
                                    ->label('الشاهد الثاني - الوجه الأمامي')
                                    ->image()
                                    ->disk('public')
                                    ->directory('birth-certificates/witnesses')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/jpeg',
                                        'image/png',
                                    ])
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('150')
                                    ->required(fn (string $operation): bool => $operation === 'create'),

                                FileUpload::make('witness_2_back')
                                    ->label('الشاهد الثاني - الوجه الخلفي')
                                    ->image()
                                    ->disk('public')
                                    ->directory('birth-certificates/witnesses')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/jpeg',
                                        'image/png',
                                    ])
                                    ->maxSize(2048)
                                    ->imagePreviewHeight('150')
                                    ->required(fn (string $operation): bool => $operation === 'create'),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('معلومات إضافية')
                    ->description('ملاحظات وبيانات إضافية مرتبطة بالشهادة')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                Textarea::make('notes')
                                    ->label('ملاحظات')
                                    ->rows(4)
                                    ->maxLength(1000),
                            ]),
                    ])
                    ->columnSpanFull(),

            ]);
    }

    private static function spanForVisibleCount(int $visibleCount): int
    {
        return match ($visibleCount) {
            1 => 6,
            2 => 3,
            3 => 2,
            default => 2,
        };
    }

    private static function fatherFieldSpan(Get $get): int
    {
        $visible = 0;
        $childId = $get('child_id');

        if (filled($childId)) {
            $visible++; // إما father_id أو father_full_name ظاهر
        }

        // إذا أضفت حقلًا إضافيًا للأب يظهر بشرط معين، زد $visible هنا بنفس شرطه.

        return self::spanForVisibleCount(max(1, $visible));
    }

    private static function motherFieldSpan(Get $get): int
    {
        $visible = 0;

        if (blank($get('mother_full_name'))) {
            $visible++;
        }

        if (blank($get('mother_id'))) {
            $visible++;
        }

        // إذا أضفت حقلًا ثالثًا للأم يظهر بشرط معين، زد $visible هنا بنفس شرطه.

        return self::spanForVisibleCount(max(1, $visible));
    }

    private static function getChild(string|int $childId): ?Citizen
    {
        static $cache = [];

        $key = (string) $childId;

        if (! array_key_exists($key, $cache)) {
            $cache[$key] = Citizen::query()
                ->select(['id', 'father_name', 'middle_name'])
                ->find($childId);
        }

        return $cache[$key];
    }

    private static function hasMatchingFather(string $childId): bool
    {
        $child = self::getChild($childId);

        if (
            ! $child ||
            blank($child->father_name) ||
            blank($child->middle_name)
        ) {
            return false;
        }

        return Citizen::query()
            ->where('verification_status', 'approved')
            ->where('gender', 'male')
            ->where('id', '!=', $child->id)
            ->where('first_name', trim($child->father_name))
            ->where('father_name', trim($child->middle_name))
            ->exists();
    }
}
