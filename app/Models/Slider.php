<?php

namespace App\Models;

use App\Models\Concerns\HasThumbnails;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

class Slider extends Model implements HasMedia
{
    use HasThumbnails;

    protected $fillable = ['title', 'subtitle', 'eyebrow', 'link', 'button_text', 'highlight', 'facts', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'facts' => 'array'];
    }

    /** Başka bir siteye giden bağlantılar yeni sekmede açılır. */
    public function isExternalLink(): bool
    {
        return Str::isUrl((string) $this->link) && ! Str::startsWith($this->link, url('/'));
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }
}
