<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'platform_connection_id',
        'external_id',
        'author_name',
        'author_id',
        'author_avatar',
        'content',
        'sentiment',
        'intent_score',
        'language',
        'is_replied',
        'replied_at',
        'raw_data',
    ];

    protected function casts(): array
    {
        return [
            'intent_score' => 'integer',
            'is_replied' => 'boolean',
            'replied_at' => 'datetime',
            'raw_data' => 'array',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function platformConnection(): BelongsTo
    {
        return $this->belongsTo(PlatformConnection::class);
    }

    public function replyLogs(): HasMany
    {
        return $this->hasMany(ReplyLog::class);
    }

    public function scopeUnreplied(Builder $query): Builder
    {
        return $query->where('is_replied', false);
    }

    public function scopeHighIntent(Builder $query): Builder
    {
        return $query->where('intent_score', '>=', 70);
    }
}
