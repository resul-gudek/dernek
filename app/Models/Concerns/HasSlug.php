<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Başlıktan (veya $slugSource alanından) benzersiz, Türkçe uyumlu slug üretir.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (blank($model->slug)) {
                $model->slug = $model->uniqueSlug($model->{$model->slugSource ?? 'title'});
            }
        });
    }

    public function uniqueSlug(string $value): string
    {
        $base = Str::slug($value, '-', 'tr') ?: Str::random(8);
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->whereKeyNot($this->getKey())->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
