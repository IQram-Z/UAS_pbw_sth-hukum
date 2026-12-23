<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'legal_service_id',
    'title',
    'regulation_number',
    'year',
    'summary',
    'external_url',
])]
class LegalReference extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<LegalService, $this>
     */
    public function legalService(): BelongsTo
    {
        return $this->belongsTo(LegalService::class, 'legal_service_id');
    }
}
