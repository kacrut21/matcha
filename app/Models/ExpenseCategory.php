<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected $table = 'expense_categories';
    protected $guarded = ['id'];
    public $timestamps = false; // Karena di SQL kamu cuma ada created_at, bukan updated_at

    // TAMBAHKAN INI
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
