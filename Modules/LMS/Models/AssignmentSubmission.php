<?php

namespace Modules\LMS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    protected $table = 'assignment_submissions';

    protected $fillable = ['assignment_id','siswa_id','file_path','answer_text','status','score','feedback'];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(\App\User::class, 'siswa_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }
}
