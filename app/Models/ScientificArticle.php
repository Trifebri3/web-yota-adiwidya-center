<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScientificArticle extends Model
{
    protected $fillable = [
        'slug', 'user_id', 'title', 'abstract', 'introduction', 'methodology',
        'results', 'discussion', 'conclusion', 'references',
        'cover_image', 'pdf_version', 'is_verified', 'published_at',
        'source_platform', 'hub_submission_id', 'status', 'reviewer_notes', 'revision_logs', 'hub_author_name', 'co_authors',
    ];

    protected $casts = [
        'user_ids' => 'array',
        'co_authors' => 'array',
        'revision_logs' => 'array',
        'title' => 'array',
        'abstract' => 'array',
        'introduction' => 'array',
        'methodology' => 'array',
        'results' => 'array',
        'discussion' => 'array',
        'conclusion' => 'array',
        'references' => 'array',
        'published_at' => 'datetime',
    ];

    // Relasi ke User untuk mendapatkan Penulis & Afiliasi
public function authors()
{
    // Relasi Many-to-Many
    return $this->belongsToMany(User::class, 'article_user');
}

// Accessor untuk mempermudah pemanggilan nama penulis di Blade
public function getAuthorDisplayAttribute()
{
    if ($this->authors->isEmpty()) {
        if (! empty($this->hub_author_name)) {
            $co = is_array($this->co_authors) && count($this->co_authors) > 0 ? ', dkk.' : '';
            return $this->hub_author_name . $co;
        }
        return 'Pusat Informasi dan Komunikasi';
    }
    return $this->authors->pluck('name')->implode(', ');
}

}
