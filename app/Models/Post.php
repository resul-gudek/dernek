<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Models\Concerns\HasThumbnails;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;

/** Haber, duyuru ve etkinlik: hepsi birer içerik, ayrım etiketlerle yapılır. */
class Post extends Model implements HasMedia
{
    use HasSlug, HasThumbnails, Publishable;

    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'is_published', 'is_featured', 'published_at', 'starts_at', 'ends_at', 'location', 'recurrence'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopeWithTag(Builder $query, string $slug): Builder
    {
        return $query->whereHas('tags', fn (Builder $q) => $q->where('tags.slug', $slug));
    }

    /** Yaklaşan etkinlikler; düzenli (haftalık) etkinlikler her zaman başta yer alır. */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q->where('starts_at', '>=', now())->orWhere('ends_at', '>=', now())->orWhereNotNull('recurrence'))
            ->orderByRaw('starts_at is not null')
            ->orderBy('starts_at');
    }

    public function isEvent(): bool
    {
        return $this->starts_at !== null || filled($this->recurrence);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
    }
}
