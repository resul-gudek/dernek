<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/** Ana sayfadaki "Seçkiler" bölümünde sekmelere ayrılan önerilen içerikler (kitap, bülten, araştırma vb.). */
class Selection extends Model implements HasMedia
{
    use InteractsWithMedia;

    /** Panelde öneri olarak sunulan sekmeler; serbest metin de girilebilir. */
    public const CATEGORIES = ['Nebevi İstikamet', 'MüslimPort', 'Araştırma', 'Kitap'];

    protected $fillable = ['category', 'title', 'description', 'link', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }
}
