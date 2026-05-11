<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberActivityLog extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'before_data' => 'array',
            'after_data' => 'array',
        ];
    }
}
