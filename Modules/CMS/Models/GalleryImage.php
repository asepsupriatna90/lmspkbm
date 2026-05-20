<?php

namespace Modules\CMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryImage extends Model
{
    protected $table = 'gallery_images';

    protected $fillable = [
        'gallery_id',
        'image',
        'caption',
        'order',
    ];

    public function gallery()
    {
        return $this->belongsTo(Gallery::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}