<?php

namespace Modules\LMS\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\LMS\Models\LearningModule;
use Modules\Enrollment\Models\Enrollment;

class EnsureEnrolled
{
    /**
     * Handle an incoming request and ensure the authenticated siswa is enrolled
     * in the classroom that owns the requested module.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Try to obtain module id from route parameters
        $moduleId = $request->route('module') ?? $request->route('id') ?? $request->get('module_id');

        if (!$moduleId) {
            // Nothing to check — allow access (admin/tutor routes protected separately)
            return $next($request);
        }

        $module = LearningModule::find($moduleId);
        if (!$module) {
            abort(404, 'Module not found');
        }

        $kelasId = $module->classroom_id ?? $module->kelas_id ?? null;

        if (!$kelasId) {
            abort(403, 'Module has no classroom');
        }

        $enrolled = Enrollment::where('siswa_id', $user->id)
            ->where('kelas_id', $kelasId)
            ->whereIn('status', ['active', 'enrolled'])
            ->exists();

        if (!$enrolled && !$user->hasRole('admin') && !$user->hasRole('tutor')) {
            abort(403, 'You are not enrolled in this class');
        }

        return $next($request);
    }
}
