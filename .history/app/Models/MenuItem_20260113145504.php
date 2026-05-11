<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_items'; // Menghubungkan ke tabel asli
    protected $fillable = ['name', 'selling_price', 'cost_price', 'is_active', 'gambar', 'urut'];

    // Menghitung margin keuntungan per produk secara otomatis
    public function getMarginAttribute()
    {
        return $this->selling_price - $this->cost_price;
    }
}
