<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ActivityReport extends Model implements HasMedia
{
    use InteractsWithMedia, Publishable;

    protected $fillable = ['title', 'year', 'description', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('file')->singleFile()->acceptsMimeTypes(['application/pdf']);
    }
}
