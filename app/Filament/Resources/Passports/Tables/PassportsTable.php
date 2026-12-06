<?php

namespace App\Filament\Resources\Passports\Tables;

use App\Filament\Filters\TwoOptionTrashedFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PassportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('passport_number')
                    ->label('رقم الجواز')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->fontFamily('mono')
                    ->size('md')
                    ->copyMessage('تم نسخ رقم الجواز'),

                TextColumn::make('citizen')
                    ->label('المواطن')
                    ->getStateUsing(
                        fn ($record): string => collect([
                            $record->citizen?->first_name,
                            $record->citizen?->father_name,
                            $record->citizen?->middle_name,
                            $record->citizen?->last_name,
                        ])
                            ->filter()
                            ->join(' ')
                    )
                    ->searchable(
                        query: function ($query, string $search): void {
                            $query->whereHas('citizen', function ($query) use ($search) {
                                $query
                                    ->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('father_name', 'like', "%{$search}%")
                                    ->orWhere('middle_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(
                        query: function ($query, string $direction): void {
                            $query->orderBy(
                                $query->getModel()->getTable() . '.citizen_id',
                                $direction
                            );
                        }
                    ),

                TextColumn::make('type')
                    ->label('نوع الجواز')
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'ordinary' => 'عادي',
                            'diplomatic' => 'دبلوماسي',
                            'official' => 'رسمي',
                            default => $state ?? 'غير محدد',
                        }
                    ),

                TextColumn::make('governorate.name_ar')
                    ->label('جهة الإصدار')
                    ->searchable()
                    ->sortable()
                    ->placeholder('غير محدد'),

                TextColumn::make('status')
                    ->label('الحالة')
                    ->formatStateUsing(
                        fn (?string $state): string => match ($state) {
                            'pending' => 'قيد الانتظار',
                            'rejected' => 'مرفوض',
                            'active' => 'سارية',
                            'expired' => 'منتهية',
                            'cancelled' => 'ملغية',
                            'lost' => 'مفقود',
                            'damaged' => 'تالف',
                            default => $state ?? 'غير محدد',
                        }
                    )
                    ->sortable(),

                TextColumn::make('issue_date')
                    ->label('تاريخ الإصدار')
                    ->date('Y-m-d')
                    ->placeholder('لم يتم الإصدار')
                    ->sortable(),

                TextColumn::make('expiry_date')
                    ->label('تاريخ الانتهاء')
                    ->date('Y-m-d')
                    ->placeholder('لم يتم تحديده')
                    ->sortable(),

                TextColumn::make('issuedBy.full_name')
                    ->label('تم إنشاء الطلب بواسطة')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('approvedBy.name')
                    ->label('تم الاعتماد بواسطة')
                    ->sortable()
                    ->placeholder('لم يتم الاعتماد')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('approved_at')
                    ->label('تاريخ الاعتماد')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('print_count')
                    ->label('مرات الطباعة')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('تاريخ الحذف')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('نوع الجواز')
                    ->options([
                        'ordinary' => 'عادي',
                        'diplomatic' => 'دبلوماسي',
                        'official' => 'رسمي',
                    ]),

                SelectFilter::make('status')
                    ->label('حالة الجواز')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'rejected' => 'مرفوض',
                        'active' => 'سارية',
                        'expired' => 'منتهية',
                        'cancelled' => 'ملغية',
                        'lost' => 'مفقود',
                        'damaged' => 'تالف',
                    ]),

                TwoOptionTrashedFilter::make()
                    ->label('سلة المحذوفات'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('عرض')
                    ->icon('heroicon-o-eye')
                    ->color('primary')
                    ->visible(
                        fn ($record): bool => auth()->user()?->can('passports.view') ?? false
                    ),

                EditAction::make()
                    ->label('تعديل')
                    ->icon('heroicon-o-pencil-square')
                    ->visible(
                        fn ($record): bool => auth()->user()?->can('passports.update') ?? false
                    ),
            ])
            ->recordActionsColumnLabel('العمليات')
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('حذف المحدد')
                        ->visible(
                            fn ($livewire): bool =>
                                (auth()->user()?->can('passports.delete') ?? false)
                                && ! (bool) data_get($livewire->tableFilters, 'trashed.value', 0)
                        )
                        ->requiresConfirmation()
                        ->modalHeading('حذف الجوازات المحددة')
                        ->modalDescription(
                            'هل أنت متأكد من حذف الجوازات المحددة؟ يمكن استعادتها من سلة المحذوفات.'
                        )
                        ->modalSubmitActionLabel('نعم، حذف'),

                    RestoreBulkAction::make()
                        ->label('استعادة المحدد')
                        ->visible(
                            fn (): bool => auth()->user()?->can('passports.restore') ?? false
                        )
                        ->requiresConfirmation()
                        ->modalHeading('استعادة الجوازات')
                        ->modalDescription(
                            'هل أنت متأكد من استعادة الجوازات المحددة؟'
                        )
                        ->modalSubmitActionLabel('نعم، استعادة'),

                    ForceDeleteBulkAction::make()
                        ->label('حذف نهائي')
                        ->visible(
                            fn (): bool => auth()->user()?->can('passports.force_delete') ?? false
                        )
                        ->requiresConfirmation()
                        ->modalHeading('حذف نهائي')
                        ->modalDescription(
                            'تحذير: سيتم حذف الجوازات نهائيًا ولا يمكن استعادتها.'
                        )
                        ->modalSubmitActionLabel('نعم، حذف نهائي'),
                ])
                    ->label('إجراءات جماعية'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
