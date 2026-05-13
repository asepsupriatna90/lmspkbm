<?php

namespace App\Helpers;

use Modules\Academic\Models\TahunAjaran;
use Illuminate\Support\Facades\Cache;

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
