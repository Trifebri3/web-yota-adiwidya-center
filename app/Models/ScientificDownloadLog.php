<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScientificDownloadLog extends Model
{
    protected $fillable = [
        'scientific_article_id',
        'email',
        'name',
        'institution',
        'lang',
        'ip_address',
        'user_agent',
    ];
}
