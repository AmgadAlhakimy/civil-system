<?php

namespace App\Filament\Resources\ServiceRequests\Tables;

use App\Models\RequestStatusHistory;
use App\Models\ServiceRequest;
use App\Services\Requests\ApproveRequestService;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServiceRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('service_name')
                    ->label('الخدمة')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('documents_count')
                    ->label('المرفقات')
                    ->state(fn (ServiceRequest $record): int => is_array($record->documents)
                        ? count(array_filter($record->documents, fn ($document) => !empty($document)))
                        : 0)
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray')
                    ->sortable(false),

                TextColumn::make('category')
                    ->label('الفئة')
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        'id_card' => 'primary',
                        'passport' => 'success',
                        'family_card' => 'warning',
                        'certificate' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'id_card' => 'بطاقة شخصية',
                        'passport' => 'جواز سفر',
                        'family_card' => 'بطاقة عائلية',
                        'certificate' => 'شهادات',
                        default => $state,
                    }),

                TextColumn::make('user.name')
                    ->label('صاحب الطلب')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('amount')
                    ->label('المبلغ')
                    ->numeric()
                    ->sortable()
                    ->weight('bold')
                    ->color('success')
                    ->formatStateUsing(
                        fn ($state, $record) =>
                            number_format((float) $state, 0) . ' ' . $record->currency
                    ),

                TextColumn::make('payment_status')
                    ->label('حالة الدفع')
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'مدفوع',
                        'pending' => 'بانتظار الدفع',
                        'failed' => 'فشل',
                        default => $state,
                    }),

                TextColumn::make('status')
                    ->label('حالة الطلب')
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'printing' => 'warning',
                        'ready' => 'success',
                        'delivered' => 'gray',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'قيد الانتظار',
                        'processing' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'rejected' => 'مرفوض',
                        'printing' => 'قيد الطباعة',
                        'ready' => 'جاهز للاستلام',
                        'delivered' => 'تم التسليم',
                        'cancelled' => 'ملغي',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('resubmission_count')
                    ->label('إعادة الإرسال')
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'gray',
                        $state === 1 => 'info',
                        $state === 2 => 'warning',
                        default => 'danger',
                    })
                    ->formatStateUsing(fn ($state): string => $state . ' / 3')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('branch.name')
                    ->label('الفرع')
                    ->toggleable()
                    ->placeholder('غير محدد'),

                TextColumn::make('created_at')
                    ->label('تاريخ الطلب')
                    ->dateTime('Y/m/d H:i')
                    ->sortable()
                    ->since(),

                TextColumn::make('reviewer.name')
                    ->label('المراجع')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('reviewed_at')
                    ->label('تاريخ المراجعة')
                    ->dateTime('Y/m/d H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->filters([
                SelectFilter::make('status')
                    ->label('حالة الطلب')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'processing' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'rejected' => 'مرفوض',
                        'printing' => 'قيد الطباعة',
                        'ready' => 'جاهز للاستلام',
                        'delivered' => 'تم التسليم',
                        'cancelled' => 'ملغي',
                    ])
                    ->multiple()
                    ->native(false),

                SelectFilter::make('category')
                    ->label('الفئة')
                    ->options([
                        'id_card' => 'بطاقة شخصية',
                        'passport' => 'جواز سفر',
                        'family_card' => 'بطاقة عائلية',
                        'certificate' => 'شهادات',
                    ])
                    ->multiple()
                    ->native(false),

                SelectFilter::make('payment_status')
                    ->label('حالة الدفع')
                    ->options([
                        'paid' => 'مدفوع',
                        'pending' => 'بانتظار الدفع',
                        'failed' => 'فشل',
                    ])
                    ->native(false),
            ])
            ->emptyStateHeading('لا توجد طلبات بعد')
            ->emptyStateDescription('ستظهر طلبات المواطنين هنا عندما يقومون بها من التطبيق.')
            ->emptyStateIcon('heroicon-o-clipboard-document-list');
    }
}
