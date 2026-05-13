<?php

namespace Modules\LMS\Services;

use Modules\Enrollment\Models\Enrollment;
use Modules\LMS\Models\LearningModule;
use Modules\LMS\Models\LearningProgress;
use App\User;
use Carbon\Carbon;

class LearningService
{
    public function isEnrolled(User $user, int $kelasId): bool
    {
        return Enrollment::where('siswa_id', $user->id)
            ->where('kelas_id', $kelasId)
            ->whereIn('status', ['active','enrolled'])
            ->exists();
    }

    public function enroll(User $user, int $kelasId, int $tahunAjaranId = null): Enrollment
    {
        return Enrollment::create([
            'siswa_id' => $user->id,
            'kelas_id' => $kelasId,
            'tahun_ajaran_id' => $tahunAjaranId,
            'status' => 'enrolled',
            'enrolled_at' => Carbon::now(),
        ]);
    }

    public function markProgress(User $user, LearningModule $module, string $status = 'in_progress', array $meta = []): LearningProgress
    {
        $enrollment = Enrollment::where('siswa_id', $user->id)
            ->where('kelas_id', $module->classroom_id)
            ->whereIn('status', ['active', 'enrolled'])
            ->latest('id')
            ->first();

        if (!$enrollment) {
            $enrollment = Enrollment::create([
                'siswa_id' => $user->id,
                'kelas_id' => $module->classroom_id,
                'status' => 'enrolled',
                'enrolled_at' => Carbon::now(),
            ]);
        }

        $progress = LearningProgress::firstOrNew([
            'user_id' => $user->id,
            'module_id' => $module->id,
        ]);

        $progress->enrollment_id = $enrollment->id;
        $progress->content_type = 'material';
        $progress->status = $status;
        $progress->progress_percentage = $status === 'completed' ? 100 : 50;

        if (!$progress->started_at) {
            $progress->started_at = Carbon::now();
        }

        if ($status === 'completed') {
            $progress->completed_at = Carbon::now();
        }

        if (isset($meta['score'])) {
            $progress->score = $meta['score'];
        }

        if (isset($meta['time_spent'])) {
            $progress->time_spent = $meta['time_spent'];
        }

        if (isset($meta['attempts_count'])) {
            $progress->attempts_count = $meta['attempts_count'];
        }

        $progress->save();

        return $progress;
    }

    public function getProgress(User $user, LearningModule $module)
    {
        return LearningProgress::where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->first();
    }
}
