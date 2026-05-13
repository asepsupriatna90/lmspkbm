<?php

namespace Modules\Media\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Media extends Model
{
    use SoftDeletes;

    protected $table = 'media';

    protected $fillable = [
        'name',
        'filename',
        'path',
        'mime_type',
        'size',
        'type',
        'uploader_id',
    ];

    public function uploader()
    {
        return $this->belongsTo(\App\User::class, 'uploader_id');
    }

    public function getUrlAttribute()
    {
        return url('/storage/' . $this->path);
    }

    public function scopeImages($query)
    {
        return $query->whereIn('type', ['image', 'jpg', 'png', 'gif']);
    }

    public function scopeDocuments($query)
    {
        return $query->whereIn('type', ['pdf', 'doc', 'docx']);
    }

    public function scopeVideos($query)
    {
        return $query->whereIn('type', ['mp4', 'avi', 'mov']);
    }
}
