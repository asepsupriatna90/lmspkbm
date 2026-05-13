<?php

namespace Modules\Enrollment\Http\Controllers;

use App\Http\Controllers\Controller;

class TutorClassroomController extends Controller
{
    public function index()
    {
        // TODO: Implement tutor assignment workflow in future phase.
        return view('enrollment::placeholder', [
            'title' => 'Tutor Classrooms',
        ]);
    }
}
