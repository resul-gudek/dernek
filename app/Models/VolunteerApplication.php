<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VolunteerApplication extends Model
{
    public const LEVELS = ['Ortaokul', 'Lise', 'Üniversite', 'Mezun / Çalışan', 'Veli'];

    protected $fillable = ['name', 'phone', 'email', 'level', 'city', 'district', 'interest', 'message', 'ip', 'kvkk_accepted_at', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'kvkk_accepted_at' => 'datetime'];
    }
}
