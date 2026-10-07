<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Slider extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['title', 'subtitle', 'eyebrow', 'link', 'button_text', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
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
