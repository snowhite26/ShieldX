<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhishingCampaign extends Model
{
    protected $fillable = [
        'title',
        'description',
        'created_by',
        'status',
        'redirect_module_id',
        'scheduled_at',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function redirectModule(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'redirect_module_id');
    }

    public function emails(): HasMany
    {
        return $this->hasMany(PhishingEmail::class, 'campaign_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(PhishingResult::class, 'campaign_id');
    }
}
