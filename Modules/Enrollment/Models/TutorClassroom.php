<?php

namespace Modules\Enrollment\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\TahunAjaran;

class TutorClassroom extends Model
{
    protected $table = 'tutor_classrooms';

    protected $fillable = [
        'tutor_id',
        'kelas_id',
        'tahun_ajaran_id',
    ];

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}



