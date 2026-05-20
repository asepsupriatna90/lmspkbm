<?php

use Illuminate\Support\Facades\Cache;
use Modules\Academic\Models\Semester;
use Modules\Academic\Models\TahunAjaran;

if (!function_exists('activeAcademicYear')) {
    /**
     * Get the active academic year
     *
     * @return \Modules\Academic\Models\TahunAjaran|null
     */
    function activeAcademicYear()
    {
        return Cache::remember('active_academic_year', 3600, function () {
            return TahunAjaran::where('status', 'active')->first();
        });
    }
}

if (!function_exists('activeAcademicYearId')) {
    /**
     * Get the ID of the active academic year
     *
     * @return int|null
     */
    function activeAcademicYearId()
    {
        $active = activeAcademicYear();
        return $active ? $active->id : null;
    }
}

if (!function_exists('activeSemester')) {
    /**
     * Get the active semester
     *
     * @return \Modules\Academic\Models\Semester|null
     */
    function activeSemester()
    {
        return Cache::remember('active_academic_semester', 3600, function () {
            $activeYear = activeAcademicYear();

            if ($activeYear) {
                return $activeYear->semesters()->where('status', 'active')->orderBy('order')->first();
            }

            return Semester::where('status', 'active')->latest('id')->first();
        });
    }
}
