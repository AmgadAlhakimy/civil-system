<?php

namespace App\Filament\Resources\FamilyCards\Schemas;

use App\Models\Citizen;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class FamilyCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('بيانات البطاقة العائلية')
                    ->description('المعلومات الأساسية للبطاقة العائلية')
                    ->icon('heroicon-o-rectangle-stack')
                    ->schema([
                        Grid::make()
                            ->columns(fn (string $operation): int => $operation === 'edit' ? 3 : 2)
                            ->schema([


                                Select::make('head_id')
                                    ->label('رب الأسرة')
                                    ->relationship(
                                        name: 'head',
                                        titleAttribute: 'first_name',
                                        modifyQueryUsing: function ($query, $record = null) {
                                            $query->where('gender', 'male')
                                                ->orderBy('first_name')
                                                ->orderBy('father_name')
                                                ->orderBy('middle_name')
                                                ->orderBy('last_name');

                                            if (! $record) {
                                                $query->where('verification_status', 'approved');
                                            }

                                            return $query;
                                        }
                                    )
                                    ->getOptionLabelFromRecordUsing(
                                        fn ($record) => collect([
                                            $record->first_name,
                                            $record->father_name,
                                            $record->middle_name,
                                            $record->last_name,
                                        ])->filter()->join(' ')
                                    )
                                    ->searchable()
                                    ->getSearchResultsUsing(function (string $search) {
                                        $searchTerms = preg_split(
                                            '/\s+/u',
                                            trim($search),
                                            -1,
                                            PREG_SPLIT_NO_EMPTY
                                        );

                                        return Citizen::query()
                                            ->where('gender', 'male')
                                            ->where('verification_status', 'approved')
                                            ->where(function ($query) use ($searchTerms) {
                                                foreach ($searchTerms as $term) {
                                                    $query->where(function ($subQuery) use ($term) {
                                                        $subQuery->where('first_name', 'like', "%{$term}%")
                                                            ->orWhere('father_name', 'like', "%{$term}%")
                                                            ->orWhere('middle_name', 'like', "%{$term}%")
                                                            ->orWhere('last_name', 'like', "%{$term}%");
                                                    });
                                                }
                                            })
                                            ->orderBy('first_name')
                                            ->orderBy('father_name')
                                            ->orderBy('middle_name')
                                            ->orderBy('last_name')
                                            ->limit(50)
                                            ->get()
                                            ->mapWithKeys(fn ($citizen) => [
                                                $citizen->id => collect([
                                                    $citizen->first_name,
                                                    $citizen->father_name,
                                                    $citizen->middle_name,
                                                    $citizen->last_name,
                                                ])->filter()->join(' '),
                                            ])
                                            ->toArray();
                                    })
                                    ->searchPrompt('ابحث بالاسم الكامل لرب الأسرة')
                                    ->searchDebounce(500)
                                    ->optionsLimit(50)
                                    ->required()
                                    ->native(false)
                                    ->disabled(
                                        fn ($record, string $operation): bool => $operation === 'edit'
                                    )
                                    ->dehydrated()
                                    ->validationMessages([
                                        'required' => 'يرجى اختيار رب الأسرة',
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
                                        'required' => 'يرجى اختيار الفرع المُصدِر للبطاقة',
                                    ]),

                                Select::make('status')
                                    ->label('الإجراء')
                                    ->options([
                                        'lost' => 'مفقودة',
                                        'damaged' => 'تالفة',
                                        'cancelled' => 'ملغاة',
                                    ])
                                    ->placeholder('اختر الإجراء')
                                    ->native(false)
                                    ->live()
                                    ->visible(
                                        fn (string $operation): bool => $operation === 'edit'
                                    )
                                    ->afterStateHydrated(
                                        function (Select $component, $state): void {
                                            if (! in_array($state, [
                                                'lost',
                                                'damaged',
                                                'cancelled',
                                            ], true)) {
                                                $component->state(null);
                                            }
                                        }
                                    )
                                    ->dehydrated(
                                        fn ($state): bool => filled($state)
                                    ),

                                Textarea::make('rejection_reason')
                                    ->label('سبب الإجراء')
                                    ->placeholder('اكتب سبب الإجراء')
                                    ->rows(3)
                                    ->maxLength(1000)
                                    ->visible(
                                        fn (Get $get, string $operation): bool => $operation === 'edit'
                                            && in_array($get('status'), [
                                                'lost',
                                                'damaged',
                                                'cancelled',
                                            ], true)
                                    )
                                    ->required(
                                        fn (Get $get): bool => in_array($get('status'), [
                                            'lost',
                                            'damaged',
                                            'cancelled',
                                        ], true)
                                    )
                                    ->columnSpanFull(),

                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('أفراد الأسرة')
                    ->description('إضافة أفراد الأسرة المرتبطين بالبطاقة')
                    ->icon('heroicon-o-users')
                    ->schema([

                        Repeater::make('members')
                            ->relationship('members')
                            ->label('أفراد الأسرة')
                            ->required()
                            ->minItems(1)
                            ->validationMessages([
                                'required' => 'يجب إضافة فرد واحد على الأقل من أفراد الأسرة',
                                'min' => 'يجب إضافة فرد واحد على الأقل من أفراد الأسرة',
                            ])
                            ->schema([

                                Grid::make(2)
                                    ->schema([

                                        Select::make('citizen_id')
                                            ->label('المواطن')
                                            ->relationship(
                                                name: 'citizen',
                                                titleAttribute: 'first_name',
                                                modifyQueryUsing: function ($query, $get, $record = null) {
                                                    $headId = $get('../../head_id');

                                                    $query->orderBy('first_name')
                                                        ->orderBy('father_name')
                                                        ->orderBy('middle_name')
                                                        ->orderBy('last_name');

                                                    if (! $record) {
                                                        $query->where(
                                                            'verification_status',
                                                            'approved'
                                                        );
                                                    }

                                                    if ($headId) {
                                                        $query->where('id', '!=', $headId);
                                                    }

                                                    return $query;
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
                                            ->searchPrompt('ابحث باسم المواطن')
                                            ->searchDebounce(500)
                                            ->optionsLimit(50)
                                            ->required()
                                            ->native(false)
                                            ->distinct()
                                            ->validationMessages([
                                                'required' => 'يرجى اختيار المواطن',
                                                'distinct' => 'لا يمكن إضافة نفس المواطن أكثر من مرة',
                                            ]),

                                        Select::make('relationship')
                                            ->label('صلة القرابة')
                                            ->options([
                                                'spouse' => 'زوج / زوجة',
                                                'child' => 'ابن / ابنة',
                                                'father' => 'أب',
                                                'mother' => 'أم',
                                                'brother' => 'أخ',
                                                'sister' => 'أخت',
                                                'other' => 'أخرى',
                                            ])
                                            ->required()
                                            ->native(false)
                                            ->validationMessages([
                                                'required' => 'يرجى تحديد صلة القرابة',
                                            ]),

                                        Textarea::make('notes')
                                            ->label('ملاحظات')
                                            ->rows(2)
                                            ->maxLength(500)
                                            ->columnSpanFull(),

                                    ]),
                            ])
                            ->mutateRelationshipDataBeforeCreateUsing(
                                function (array $data): array {
                                    $data['added_by'] = auth()->id();
                                    $data['is_active'] = true;

                                    return $data;
                                }
                            )
                            ->addActionLabel('إضافة فرد')
                            ->defaultItems(0)
                            ->reorderable(false)
                            ->collapsible()
                            ->itemLabel(function (array $state): ?string {
                                if (empty($state['citizen_id'])) {
                                    return 'فرد جديد';
                                }

                                $citizen = Citizen::find($state['citizen_id']);

                                if (! $citizen) {
                                    return 'فرد جديد';
                                }

                                return collect([
                                    $citizen->first_name,
                                    $citizen->father_name,
                                    $citizen->middle_name,
                                    $citizen->last_name,
                                ])
                                    ->filter()
                                    ->join(' ');
                            }),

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
                                    ->directory('family-cards/witnesses')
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
                                    ->directory('family-cards/witnesses')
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
                                    ->directory('family-cards/witnesses')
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
                                    ->directory('family-cards/witnesses')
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
                    ->description('ملاحظات وبيانات إضافية مرتبطة بالبطاقة')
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
}
