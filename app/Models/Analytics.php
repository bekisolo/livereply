<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analytics extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'campaign_id',
        'date',
        'comments_scanned',
        'replies_sent',
        'unique_commenters',
        'avg_sentiment',
        'avg_intent_score',
        'top_languages',
        'top_keywords',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'comments_scanned' => 'integer',
            'replies_sent' => 'integer',
            'unique_commenters' => 'integer',
            'avg_sentiment' => 'float',
            'avg_intent_score' => 'float',
            'top_languages' => 'array',
            'top_keywords' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
