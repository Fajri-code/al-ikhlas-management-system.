<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZakatFitrah extends Model
{
    protected $fillable = [
        'receipt_number',
        'user_id',
        'muzakki_name',
        'phone',
        'address',
        'people_count',
        'type',
        'rice_kg',
        'money_amount',
        'paid_at',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'date',
            'people_count' => 'integer',
            'rice_kg' => 'float',
            'money_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
