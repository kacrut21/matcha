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

    // --- TAMBAHKAN INI BRO ---
    // Relasi: Item transaksi ini punya tambahan (addons) apa saja?
    public function addons()
    {
        // Kita hubungkan ke tabel transaction_item_addons
        return $this->hasMany(TransactionItemAddon::class, 'transaction_item_id', 'id');
    }
}
