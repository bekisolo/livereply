<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AutoReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'name',
        'trigger_type',
        'trigger_value',
        'reply_templates',
        'delay_seconds',
        'priority',
        'is_active',
        'max_replies_per_hour',
        'total_replies_sent',
    ];

    protected function casts(): array
    {
        return [
            'trigger_value' => 'array',
            'reply_templates' => 'array',
            'is_active' => 'boolean',
            'total_replies_sent' => 'integer',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function replyLogs(): HasMany
    {
        return $this->hasMany(ReplyLog::class);
    }
}
