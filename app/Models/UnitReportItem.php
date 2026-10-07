<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnitReportItem extends Model
{
    protected $fillable = ['unit_report_id', 'body', 'sort'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(UnitReport::class, 'unit_report_id');
    }
}
