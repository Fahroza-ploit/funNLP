<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortLink extends Model
{
    protected $fillable = [
        'target_url',
        'short_code',
        'expired_days',
        'expired_at',
    ];
}
