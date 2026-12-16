<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhotoApproval extends Model
{
    protected $fillable = [
        'photo_id', 'reviewer_telegram_user_id', 'action', 'notes',
    ];

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            TelegramUser::class,
            'reviewer_telegram_user_id'
        );
    }
}
