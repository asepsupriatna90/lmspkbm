<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Media\Models\Media;

/**
 * Trait for Eloquent models that can have polymorphic media attachments
 * This trait should only be used on classes that extend Illuminate\Database\Eloquent\Model
 *
 * @mixin Model
 */
trait HasPolymorphicMedia
{
    /**
     * Get all media for this model
     */
    public function media(): MorphMany
    {
        /** @var Model $this */
        return $this->morphMany(Media::class, 'mediable');
    }

    /**
     * Get images only
     */
    public function images()
    {
        return $this->media()->whereIn('type', ['image', 'jpg', 'png', 'gif', 'jpeg', 'webp']);
    }

    /**
     * Get documents only
     */
    public function documents()
    {
        return $this->media()->whereIn('type', ['document', 'pdf', 'doc', 'docx', 'txt']);
    }

    /**
     * Get videos only
     */
    public function videos()
    {
        return $this->media()->whereIn('type', ['video', 'mp4', 'avi', 'mov', 'wmv']);
    }

    /**
     * Attach media to this model
     */
    public function attachMedia($mediaId)
    {
        /** @var Model $this */
        $media = Media::find($mediaId);
        if ($media) {
            $media->update([
                'mediable_type' => get_class($this),
                'mediable_id' => $this->getKey(),
            ]);
        }
        return $this;
    }

    /**
     * Detach media from this model
     */
    public function detachMedia($mediaId = null)
    {
        $query = $this->media();
        if ($mediaId) {
            $query->where('id', $mediaId);
        }
        $query->update([
            'mediable_type' => null,
            'mediable_id' => null,
        ]);
        return $this;
    }

    /**
     * Get primary image/thumbnail
     */
    public function getThumbnailAttribute()
    {
        $image = $this->images()->first();
        return $image ? $image->getUrlAttribute() : null;
    }

    /**
     * Get all media URLs
     */
    public function getMediaUrlsAttribute()
    {
        return $this->media()->get()->map(function ($media) {
            return [
                'id' => $media->id,
                'name' => $media->name,
                'url' => $media->getUrlAttribute(),
                'type' => $media->type,
                'size' => $media->size,
            ];
        });
    }
}