<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_items'; // Menghubungkan ke tabel asli
    public $timestamps = true; // Karena di SQL ada created_at & updated_at

    protected $fillable = [
        'name', 'selling_price', 'cost_price', 'is_active', 'gambar', 'urut'
    ];
}
