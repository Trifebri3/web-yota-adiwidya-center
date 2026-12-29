<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitorProfile extends Model
{
    protected $fillable = [
        'visitor_uuid',
        'user_id',
        'consent_status',
        'consent_preferences',
        'consented_at',
        'ip_address',
        'country',
        'region',
        'city',
        'timezone',
        'device_type',
        'browser',
        'os',
        'language',
        'screen_resolution',
        'viewport',
        'network_type',
        'first_referrer',
        'first_utm_source',
        'first_utm_medium',
        'first_utm_campaign',
        'user_agent',
        'visit_count',
        'first_seen_at',
        'last_seen_at',
    ];

    protected $casts = [
        'consent_preferences' => 'array',
        'consented_at' => 'datetime',
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function pageViews(): HasMany
    {
        return $this->hasMany(VisitorPageView::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
