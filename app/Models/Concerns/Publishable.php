<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    public function scopePublished(Builder $query): Builder
    {
        $query->where('is_published', true);

        if (in_array('published_at', $this->getFillable(), true)) {
            $query->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
        }

        return $query;
    }
}
