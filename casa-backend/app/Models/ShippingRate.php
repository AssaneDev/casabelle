<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingRate extends Model
{
    protected $fillable = ['zone_id', 'name', 'carrier', 'min_weight', 'max_weight', 'min_price', 'price', 'is_free_above', 'estimated_days'];
    protected $casts = [
        'price' => 'decimal:2',
        'min_weight' => 'decimal:3',
        'max_weight' => 'decimal:3',
        'min_price' => 'decimal:2',
        'is_free_above' => 'decimal:2',
    ];

    public function zone(): BelongsTo { return $this->belongsTo(ShippingZone::class, 'zone_id'); }
}
