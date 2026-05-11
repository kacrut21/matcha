<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    public $timestamps = false;
    protected $guarded = ['id'];

    // Relasi: Item transaksi itu produk apa?
    public function menu()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}
