<?php

namespace Modules\CMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gallery extends Model
{
    use SoftDeletes;

    protected $table = 'galleries';

    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'type',
        'status',
        'published_at',
        'created_by',
        'images',
        'metadata',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'images' => 'array',
        'metadata' => 'array',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }
}
