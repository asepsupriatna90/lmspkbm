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
        'metadata',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function galleryImages()
    {
        return $this->hasMany(GalleryImage::class)->ordered();
    }

    public function getCoverImageAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Fallback to first gallery image
        $firstImage = $this->galleryImages()->first();
        return $firstImage ? $firstImage->image : null;
    }
}
