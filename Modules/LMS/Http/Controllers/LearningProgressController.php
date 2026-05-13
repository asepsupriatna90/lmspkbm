<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\LMS\Models\LearningProgress;

class LearningProgressController extends Controller
{
    public function index()
    {
        return view('lms::portal.section', [
            'layout' => 'layouts.admin',
            'title' => 'Learning Progress',
            'headline' => 'Progress Tracking LMS',
            'message' => 'Progress module per siswa disimpan dalam database dan dipakai sebagai dasar nilai serta sertifikat.',
        ]);
    }
}
