<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'telegram_user_id', 'full_name', 'phone', 'guest_side',
        'guest_count', 'table_number', 'invitation_code',
        'rsvp_status', 'notes', 'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
            'checked_in_at' => 'datetime',
        ];
    }

    public function telegramUser(): BelongsTo
    {
        return $this->belongsTo(TelegramUser::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}
