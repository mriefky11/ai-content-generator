<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentHistory extends Model
{
    protected $fillable = [
        'user_id',
        'content_type',
        'topic',
        'keywords',
        'target_audience',
        'tone',
        'max_words',
        'prompt',
        'result',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
