<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeddingSetting extends Model
{
    protected $fillable = [
        'setting_key', 'setting_value', 'group_name', 'is_public',
    ];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }
}
