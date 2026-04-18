<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = ['name', 'type', 'conditions', 'rewards', 'is_active', 'starts_at', 'expires_at'];
    protected $casts = [
        'conditions' => 'array',
        'rewards' => 'array',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
