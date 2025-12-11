<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_no',
        'invoice_no',
        'user_id',
        'created_by',
        'type',
        'items',
        'total_amount',
        'payment_method',
        'credit_name',
        'customer_name',
        'total',
    ];

    protected $casts = [
        'items' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            // Generate sale_no if not provided
            if (!$model->sale_no) {
                $lastSale = Sale::latest('id')->first();
                $nextNumber = ($lastSale ? intval(substr($lastSale->sale_no, -5)) : 0) + 1;
                $model->sale_no = 'SALE-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
