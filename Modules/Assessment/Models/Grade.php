<?php

namespace Modules\Assessment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\TahunAjaran;

class Grade extends Model
{
    protected $fillable = [
        'user_id',
        'kelas_id',
        'tahun_ajaran_id',
        'final_score',
        'grade_letter',
        'comments',
    ];

    protected $casts = [
        'final_score' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\User::class);
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    // TODO: Implement grade calculation logic in future phase.
}


