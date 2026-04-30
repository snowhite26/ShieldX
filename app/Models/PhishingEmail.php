<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhishingEmail extends Model
{
    protected $fillable = [
        'campaign_id',
        'subject',
        'body',
        'sender_name',
        'sender_email',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(PhishingCampaign::class, 'campaign_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(PhishingResult::class);
    }
}
