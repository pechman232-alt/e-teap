<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Photo extends Model
{
    protected $fillable = [
        'telegram_user_id',
        'guest_id',
        'file_path',
        'caption',
        'album',
        'is_featured',
        'is_cover',
        'status',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_cover' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function telegramUser(): BelongsTo
    {
        return $this->belongsTo(TelegramUser::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(PhotoApproval::class);
    }
}
