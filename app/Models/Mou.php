<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mou extends Model
{
    protected $fillable = [
        'title',
        'file_path',
        'file_name',
        'category_id',
        'valid_from',
        'valid_until',
        'status',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'valid_from'  => 'date',
        'valid_until' => 'date',
    ];

    // === Relations ===
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // === Accessors ===

    /** Sisa hari sampai expired (negatif = sudah expired) */
    public function getDaysRemainingAttribute(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->valid_until->startOfDay(), false);
    }

    /** Sudah expired */
    public function getIsExpiredAttribute(): bool
    {
        return $this->valid_until->isPast();
    }

    /** Sisa <= 3 bulan (critical) */
    public function getIsCriticalAttribute(): bool
    {
        return !$this->is_expired && $this->valid_until->lte(now()->addMonths(3));
    }

    /** Sisa <= 6 bulan (warning) */
    public function getIsWarningAttribute(): bool
    {
        return !$this->is_expired && $this->valid_until->lte(now()->addMonths(6));
    }

    /** Label notifikasi */
    public function getNotifLevelAttribute(): string
    {
        if ($this->is_expired)  return 'expired';
        if ($this->is_critical) return 'critical';
        if ($this->is_warning)  return 'warning';
        return 'safe';
    }
}
