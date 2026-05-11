<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_active' => 'boolean',
        'auto_apply_day' => 'integer',
        'discount_type' => 'string',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getAutoApplyDayLabelAttribute(): string
    {
        return match ($this->auto_apply_day) {
            5 => 'Jumat',
            default => '-',
        };
    }
}
