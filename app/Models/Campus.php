<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name'])]
class Campus extends Model
{
    /**
     * Gedung yang berada di kampus ini.
     */
    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }
}
