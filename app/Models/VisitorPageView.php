<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorPageView extends Model
{
    protected $fillable = [
        'visitor_profile_id',
        'session_id',
        'url',
        'path',
        'page_title',
        'referrer',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'ip_address',
        'country',
        'device_type',
        'browser',
        'os',
        'language',
        'timezone',
        'screen_resolution',
        'viewport',
        'duration_seconds',
        'metadata',
        'visited_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'visited_at' => 'datetime',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(VisitorProfile::class, 'visitor_profile_id');
    }
}
