<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
     use HasFactory;

    protected $fillable = [
        'transfer_no',
        'created_by',
        'items',
        'status',
        'slip',
    ];

    protected $casts = [
        'items' => 'array',
        'slip' => 'array',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->transfer_no)) {
                $last = self::latest('id')->first();
                $nextNumber = ($last && isset($last->transfer_no)) ? intval(substr($last->transfer_no, -5)) : 0;
                $nextNumber++;
                $model->transfer_no = 'TRF-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }

            if (empty($model->created_by) && function_exists('auth')) {
                $model->created_by = auth()->id() ?? null;
            }
        });
    }
}
