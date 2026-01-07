<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simulation extends Model
{
    protected $fillable = [
        'daily_savings',
        'weekly_result',
        'monthly_result',
        'semester_result',
        'yearly_result',
    ];

    protected $casts = [
        'daily_savings' => 'decimal:2',
        'weekly_result' => 'decimal:2',
        'monthly_result' => 'decimal:2',
        'semester_result' => 'decimal:2',
        'yearly_result' => 'decimal:2',
    ];
}