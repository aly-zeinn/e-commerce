<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedOffer extends Model
{
    protected $fillable = [
        'position',
        'image',
        'title',
        'old_price',
        'new_price',
        'link',
        'countdown_date',
        'features',
        'order',
        'is_active',
    ];

    protected $casts = [
        'order' => 'integer',
        'is_active' => 'boolean',
        'features' => 'array',
    ];
}
