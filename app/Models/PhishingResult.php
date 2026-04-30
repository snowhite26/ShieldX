<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PhishingResult extends Model
{
    protected $fillable = [
        'campaign_id',
        'user_id',
        'phishing_email_id',
        'tracking_token',
        'email_sent_at',
        'opened_at',
        'clicked_at',
        'reported_at',
        'redirected_to_training',
    ];

    protected function casts(): array
    {
        return [
            'email_sent_at' => 'datetime',
            'opened_at' => 'datetime',
            'clicked_at' => 'datetime',
            'reported_at' => 'datetime',
            'redirected_to_training' => 'boolean',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(PhishingCampaign::class, 'campaign_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function phishingEmail(): BelongsTo
    {
        return $this->belongsTo(PhishingEmail::class);
    }
}
