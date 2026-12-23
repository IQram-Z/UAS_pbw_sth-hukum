<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description'])]
class LegalCategory extends Model
{
    /**
     * @return HasMany<LegalService, $this>
     */
    public function legalServices(): HasMany
    {
        return $this->hasMany(LegalService::class, 'legal_category_id');
    }
}
