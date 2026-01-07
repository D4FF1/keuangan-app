<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipsProgress extends Model
{
    protected $fillable = [
        'tip_number',
        'is_completed',
        'notes',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];
}
