<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScrollVideoProduct extends Model
{
    protected $fillable = ['video_id', 'product_id', 'variant_id', 'x_position', 'y_position'];

    public function video(): BelongsTo { return $this->belongsTo(ScrollVideo::class, 'video_id'); }
    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class, 'variant_id'); }
}
