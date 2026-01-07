<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    protected $fillable = [
        'target_name',
        'target_amount',
        'daily_savings',
        'days_needed',
        'target_date',
        'is_completed',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'daily_savings' => 'decimal:2',
        'target_date' => 'date',
        'is_completed' => 'boolean',
    ];
}
