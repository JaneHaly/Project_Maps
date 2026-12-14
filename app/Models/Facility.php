<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name', 'icon'])]
class Facility extends Model
{
    /**
     * Gedung yang memiliki fasilitas ini.
     */
    public function buildings(): BelongsToMany
    {
        return $this->belongsToMany(Building::class);
    }
}
