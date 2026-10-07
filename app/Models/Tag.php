<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasSlug;

    /** Sitede kendi sayfası olan sistem etiketleri. */
    public const NEWS = 'haber';

    public const ANNOUNCEMENT = 'duyuru';

    public const EVENT = 'etkinlik';

    protected string $slugSource = 'name';

    protected $fillable = ['name', 'slug'];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
