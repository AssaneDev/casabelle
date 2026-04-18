<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = ['order_id', 'provider', 'provider_transaction_id', 'amount', 'currency', 'status', 'metadata'];
    protected $casts = ['amount' => 'decimal:2', 'metadata' => 'array'];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function refunds(): HasMany { return $this->hasMany(Refund::class); }
}
