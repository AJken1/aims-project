<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'status',
        'stock_quantity',
        'acquisition_date',
        'expiration_date',
        'serial_number',
    ];

    protected $casts = [
        'acquisition_date' => 'date',
        'expiration_date' => 'date',
        'stock_quantity' => 'integer',
    ];

    /**
     * Get the category that owns the item.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all stock logs for this item.
     */
    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get all audit logs for this item.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'model_id')
            ->where('model_type', self::class)
            ->orderBy('created_at', 'desc');
    }

    /**
     * Check if item is low stock (less than 10% or less than 10 units).
     */
    public function isLowStock(): bool
    {
        return $this->stock_quantity < 10 || ($this->stock_quantity / 100) < 0.1;
    }

    /**
     * Check if item is expiring soon (within 30 days).
     */
    public function isExpiringSoon(): bool
    {
        if (!$this->expiration_date) {
            return false;
        }

        return $this->expiration_date->isFuture() 
            && $this->expiration_date->diffInDays(now()) <= 30;
    }

    /**
     * Check if item has exceeded 5-year lifecycle.
     */
    public function hasExceededLifecycle(): bool
    {
        if (!$this->acquisition_date) {
            return false;
        }

        return $this->acquisition_date->addYears(5)->isPast();
    }

    /**
     * Update status based on lifecycle rules.
     */
    public function updateStatusBasedOnLifecycle(): void
    {
        if ($this->hasExceededLifecycle()) {
            $this->status = 'unserviceable';
            $this->saveQuietly();
        } elseif ($this->isExpiringSoon()) {
            $this->status = 'expiring';
            $this->saveQuietly();
        }
    }
}
