<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $fillable = ['payment_id', 'amount', 'reason', 'provider_refund_id'];
    protected $casts = ['amount' => 'decimal:2'];

    public function payment(): BelongsTo { return $this->belongsTo(Payment::class); }
}
