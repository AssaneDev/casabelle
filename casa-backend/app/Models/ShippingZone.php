<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingZone extends Model
{
    protected $fillable = ['name', 'countries'];
    protected $casts = ['countries' => 'array'];

    public function rates(): HasMany { return $this->hasMany(ShippingRate::class, 'zone_id'); }
}
