<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Matikan timestamp otomatis karena di DB kamu ga ada 'updated_at'
    public $timestamps = false;

    protected $guarded = ['id'];

    // Relasi: 1 Transaksi punya banyak Item
    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
