<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    protected $fillable = [
        'product_id',
        'change',
        'source_type',
        'source_id',
        'note',
        'user_id',
    ];
}
