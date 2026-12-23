<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'legal_category_id',
    'author_id',
    'type',
    'title',
    'slug',
    'summary',
    'content',
    'service_type',
    'availability_status',
    'thumbnail_path',
    'attachment_path',
    'status',
    'published_at',
])]
class LegalService extends Model
{
    public const TYPE_SERVICE = 'service';

    public const TYPE_ARTICLE = 'article';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const AVAILABILITY_AVAILABLE = 'tersedia';

    public const AVAILABILITY_LIMITED = 'terbatas';

    public const AVAILABILITY_CLOSED = 'ditutup';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<LegalCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(LegalCategory::class, 'legal_category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return HasMany<LegalReference, $this>
     */
    public function references(): HasMany
    {
        return $this->hasMany(LegalReference::class, 'legal_service_id');
    }

    /**
     * @return HasMany<ConsultationRequest, $this>
     */
    public function consultationRequests(): HasMany
    {
        return $this->hasMany(ConsultationRequest::class, 'legal_service_id');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeServices(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_SERVICE);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeArticles(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_ARTICLE);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function thumbnailUrl(): ?string
    {
        return $this->resolveMediaUrl($this->thumbnail_path);
    }

    public function attachmentUrl(): ?string
    {
        return $this->resolveMediaUrl($this->attachment_path);
    }

    protected function resolveMediaUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $disk = (string) config('filesystems.media_disk', 'public');

        if ($disk === 'public') {
            return asset('storage/'.ltrim($path, '/'));
        }

        return Storage::disk($disk)->url($path);
    }
}
