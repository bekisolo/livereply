<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'platform_connection_id',
        'name',
        'status',
        'target_type',
        'target_id',
        'target_url',
        'auto_reply_enabled',
        'reply_delay_seconds',
        'settings',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'auto_reply_enabled' => 'boolean',
            'settings' => 'array',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function platformConnection(): BelongsTo
    {
        return $this->belongsTo(PlatformConnection::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function autoReplies(): HasMany
    {
        return $this->hasMany(AutoReply::class);
    }

    public function replyLogs(): HasMany
    {
        return $this->hasMany(ReplyLog::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(Analytics::class);
    }
}
