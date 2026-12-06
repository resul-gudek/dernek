<?php

namespace App\Models\Concerns;

use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Medya kütüphanesi + yüklenen görsellerden liste/kart görünümleri için küçük (WebP) kopyalar.
 * InteractsWithMedia yerine kullanılır. Kopya henüz üretilmemişse özgün dosyaya düşülür;
 * mevcut görseller için: php artisan media-library:regenerate --only-missing
 */
trait HasThumbnails
{
    use InteractsWithMedia;

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(720)
            ->format('webp')
            ->quality(80)
            ->nonQueued();
    }

    /** Koleksiyondaki ilk görselin küçük kopyasının adresi (görsel yoksa boş metin). */
    public function thumbUrl(string $collection): string
    {
        return (string) $this->getFirstMedia($collection)?->getAvailableUrl(['thumb']);
    }
}
