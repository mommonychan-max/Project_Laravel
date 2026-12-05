<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
    'province_id',
    'name',
    'slug',
    'description',
    'image',
    'latitude',
    'longitude',
    'category',
    'full_description',
    'history',
    'address',
    'opening_hours',
    'entrance_fee',
    'google_maps_url',
];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }
    public function images(): HasMany
{
    return $this->hasMany(DestinationImage::class)
        ->orderBy('sort_order');
}
}
