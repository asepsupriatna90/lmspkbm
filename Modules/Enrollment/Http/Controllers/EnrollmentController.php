<?php

namespace Modules\Enrollment\Http\Controllers;

use App\Http\Controllers\Controller;

class EnrollmentController extends Controller
{
    public function index()
    {
        // TODO: Implement student enrollment workflow in future phase.
        return view('enrollment::placeholder', [
            'title' => 'Enrollments',
        ]);
    }
}
