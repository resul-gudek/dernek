<?php

namespace App\Models;

use App\Enums\Channel;
use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = ['name', 'channel', 'subject', 'body'];

    protected function casts(): array
    {
        return ['channel' => Channel::class];
    }
}
