<?php

namespace App\Models;

use App\Payments\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'provider',
        'external_id',
        'order_id',
        'amount',
        'currency',
        'description',
        'status',
        'payment_url',
        'raw_response',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'status' => PaymentStatus::class,
        'raw_response' => 'array',
    ];
}
