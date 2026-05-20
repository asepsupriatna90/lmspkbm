<?php

namespace Modules\CBT\Http\Controllers;

use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.cbt');
    }
}
