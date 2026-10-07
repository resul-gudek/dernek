<?php

namespace App\Models;

use App\Enums\OrgLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Teşkilat ağacındaki düğüm: başkanlık → komisyon → birim. Düzey üst düğümden otomatik belirlenir. */
class OrgUnit extends Model
{
    protected $fillable = ['parent_id', 'name', 'key', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['level' => OrgLevel::class, 'is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (OrgUnit $unit) {
            $parentLevel = $unit->parent_id ? static::find($unit->parent_id)?->level : null;

            $unit->level = match (true) {
                $unit->parent_id === null => OrgLevel::Root,
                $parentLevel === OrgLevel::Root => OrgLevel::Commission,
                default => OrgLevel::Unit,
            };
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort')->orderBy('name');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(OrgAssignment::class);
    }

    public function activeAssignments(): HasMany
    {
        return $this->assignments()->active();
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(UnitReport::class);
    }

    /** Kendisi ve tüm alt düğümlerinin kimlikleri. */
    public function descendantIds(): array
    {
        return static::expandWithDescendants([$this->id]);
    }

    /** @param  list<int>  $ids */
    public static function expandWithDescendants(array $ids): array
    {
        $all = $ids;
        $frontier = $ids;

        while ($frontier && ($children = static::whereIn('parent_id', $frontier)->pluck('id')->diff($all)->all())) {
            $all = [...$all, ...$children];
            $frontier = $children;
        }

        return array_values(array_unique($all));
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isOrgWide() ? $query : $query->whereKey($user->managedOrgUnitIds());
    }

    /**
     * Seçim listeleri için "Komisyon › Birim" biçiminde etiketler; ağaç sırasıyla.
     *
     * @return array<int, string>
     */
    public static function selectOptions(?User $user = null, bool $includeUnits = true): array
    {
        $units = static::query()
            ->when($user, fn (Builder $q) => $q->visibleTo($user))
            ->when(! $includeUnits, fn (Builder $q) => $q->where('level', '!=', OrgLevel::Unit))
            ->get();

        $everything = static::all()->keyBy('id');

        return $units
            ->map(function (OrgUnit $unit) use ($everything) {
                $names = [];
                $sortKey = [];
                for ($node = $unit; $node; $node = $everything[$node->parent_id] ?? null) {
                    array_unshift($names, $node->name);
                    array_unshift($sortKey, str_pad((string) $node->sort, 5, '0', STR_PAD_LEFT).$node->name);
                }

                return ['id' => $unit->id, 'label' => implode(' › ', $names), 'key' => implode('|', $sortKey)];
            })
            ->sortBy('key')
            ->pluck('label', 'id')
            ->all();
    }

    public function fullName(): string
    {
        return static::selectOptions()[$this->id] ?? $this->name;
    }
}
