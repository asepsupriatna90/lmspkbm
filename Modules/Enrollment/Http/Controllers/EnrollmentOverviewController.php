<?php

namespace Modules\Enrollment\Http\Controllers;

use App\Http\Controllers\Controller;

class EnrollmentOverviewController extends Controller
{
    public function index()
    {
        // TODO: Add enrollment overview and class membership summary in future phase.
        return view('enrollment::dashboard');
    }
}
