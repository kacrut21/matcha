<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionItemAddon extends Model
{
    protected $guarded = ['id'];
    // Jika tidak pakai timestamps (created_at/updated_at), set ke false
    // public $timestamps = false;
}
