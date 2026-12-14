<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'campus_id',
    'slug',
    'name',
    'latitude',
    'longitude',
    'description',
    'address',
    'photo_path',
    'summary',
    'badge_label',
    'badge_variant',
    'marker_icon',
    'marker_tone',
    'show_in_sidebar',
])]
class Building extends Model
{
    /**
     * Kampus tempat gedung ini berada.
     */
    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }

    /**
     * Fasilitas yang ditugaskan ke gedung ini.
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class);
    }

    /**
     * Denah lantai milik gedung ini.
     */
    public function floorPlans(): HasMany
    {
        return $this->hasMany(FloorPlan::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'show_in_sidebar' => 'boolean',
        ];
    }
}
