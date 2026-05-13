<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    protected $table = 'materials';

    protected $fillable = [
        'title',
        'content',
        'summary',
        'module_id',
        'uploaded_by',
        'order',
        'type',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'is_downloadable',
        'estimated_read_time',
        'metadata',
        'judul',
        'ringkasan',
        'urutan',
    ];

    protected $casts = [
        'is_downloadable' => 'boolean',
        'metadata' => 'array',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(LearningModule::class, 'module_id');
    }
}


