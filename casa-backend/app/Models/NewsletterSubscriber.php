<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'first_name', 'status', 'token', 'subscribed_at'];
    protected $casts = ['subscribed_at' => 'datetime'];
}
