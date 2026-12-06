<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    public const LOCATIONS = ['header' => 'Üst Menü', 'footer_quick' => 'Alt Menü · Hızlı Erişim', 'footer' => 'Alt Menü · Bağlantılar'];

    /** Alt öğe sayısı bu eşiği aşan üst menü başlıkları geniş (mega) panel olarak açılır. */
    public const MEGA_THRESHOLD = 5;

    protected $fillable = ['location', 'parent_id', 'label', 'description', 'url', 'open_in_new_tab', 'sort'];

    protected function casts(): array
    {
        return ['open_in_new_tab' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('menus'));
        static::deleted(fn () => Cache::forget('menus'));
    }

    /** Göreli yolları (/haberler, sayfa/hakkimizda) geçerli site adresine çevirir. */
    protected function href(): Attribute
    {
        return Attribute::get(function (): string {
            $url = trim((string) $this->url);

            if ($url === '' || Str::startsWith($url, ['#', 'mailto:', 'tel:', '//']) || Str::isUrl($url)) {
                return $url ?: '#';
            }

            return url($url);
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort');
    }

    /** @return Collection<int, MenuItem> */
    public static function tree(string $location): Collection
    {
        $menus = Cache::rememberForever('menus', fn () => static::query()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort')
            ->get()
            ->groupBy('location'));

        return $menus->get($location, new Collection);
    }
}
