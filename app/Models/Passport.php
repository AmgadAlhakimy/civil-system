<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Passport extends Model
{
    use HasFactory, HasUuids, SoftDeletes, LogsActivity;

    protected $fillable = [
        'citizen_id',
        'passport_number',
        'witness_1_front',
        'witness_1_back',
        'witness_2_front',
        'witness_2_back',
        'governorate_id',
        'issue_date',
        'expiry_date',
        'type',
        'status',
        'notes',
        'rejection_reason',
        'print_count',
        'issued_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'approved_at' => 'datetime',
        'print_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (Passport $passport): void {
            if (filled($passport->passport_number)) {
                return;
            }

            do {
                $passportNumber = '';

                for ($i = 0; $i < 8; $i++) {
                    $passportNumber .= (string) random_int(0, 9);
                }
            } while (
                static::withTrashed()
                    ->where('passport_number', $passportNumber)
                    ->exists()
            );

            $passport->passport_number = $passportNumber;
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class, 'governorate_id');
    }

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function validityYears(): int
    {
        return 6;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date !== null
            && $this->expiry_date->lt(today());
    }

    public function isActive(): bool
    {
        return $this->status === 'active'
            && ! $this->isExpired();
    }

    public function updateExpirationStatus(): void
    {
        if (
            $this->expiry_date !== null
            && $this->expiry_date->isPast()
            && $this->status === 'active'
        ) {
            $this->update([
                'status' => 'expired',
            ]);
        }
    }
}
