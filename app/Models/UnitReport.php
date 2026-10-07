<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Komisyon/birimin dönemlik (haftalık) raporu; içeriği madde madde yazılır. */
class UnitReport extends Model
{
    protected $fillable = ['org_unit_id', 'period_start', 'title', 'status', 'submitted_at'];

    protected function casts(): array
    {
        return ['period_start' => 'date', 'status' => ReportStatus::class, 'submitted_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::saving(function (UnitReport $report) {
            if ($report->status === ReportStatus::Submitted) {
                $report->submitted_at ??= now();
            } else {
                $report->submitted_at = null;
            }
        });
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrgUnit::class, 'org_unit_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(UnitReportItem::class)->orderBy('sort');
    }
}
