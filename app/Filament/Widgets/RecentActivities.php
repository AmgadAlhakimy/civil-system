<?php

namespace App\Filament\Widgets;

use App\Models\ServiceRequest;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentActivities extends TableWidget
{
    protected static ?string $heading = 'آخر الطلبات';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ServiceRequest::query()
                    ->with(['user'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('request_number')
                    ->label('رقم الطلب')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable(),

                TextColumn::make('service_name')
                    ->label('الخدمة'),

                TextColumn::make('user.name')
                    ->label('صاحب الطلب')
                    ->default('غير معروف'),

                TextColumn::make('category')
                    ->label('الفئة')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'id_card' => 'بطاقة شخصية',
                        'passport' => 'جواز سفر',
                        'family_card' => 'بطاقة عائلية',
                        'certificate' => 'شهادات',
                        default => $state ?? 'غير محدد',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'id_card' => 'primary',
                        'passport' => 'success',
                        'family_card' => 'warning',
                        'certificate' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('status')
                    ->label('حالة الطلب')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'pending' => 'قيد الانتظار',
                        'processing' => 'قيد المراجعة',
                        'approved' => 'مقبول',
                        'rejected' => 'مرفوض',
                        'printing' => 'قيد الطباعة',
                        'ready' => 'جاهز للاستلام',
                        'delivered' => 'تم التسليم',
                        'cancelled' => 'ملغي',
                        default => $state ?? 'غير معروف',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        'printing' => 'warning',
                        'ready' => 'success',
                        'delivered' => 'gray',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('تاريخ الطلب')
                    ->dateTime('Y-m-d H:i'),
            ])
            ->paginated(false);
    }
}
