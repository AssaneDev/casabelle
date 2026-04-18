<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScrollVideoLike extends Model
{
    protected $fillable = ['video_id', 'customer_id', 'ip_address'];

    public function video(): BelongsTo { return $this->belongsTo(ScrollVideo::class, 'video_id'); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
}
