<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Ingredient extends Model
{
    // Gunakan guarded kosong agar semua kolom bisa diisi (cara praktis)
    protected $guarded = [];

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    // ATAU sebutkan satu-satu yang boleh diisi (cara lebih aman)
    // protected $fillable = ['name', 'unit', 'stock', 'min_stock'];
}
