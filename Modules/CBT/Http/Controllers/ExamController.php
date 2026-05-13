<?php

namespace Modules\CBT\Http\Controllers;

use App\Http\Controllers\Controller;

class ExamController extends Controller
{
    public function index()
    {
        // TODO: Implement exam management in future phase.
        return view('cbt::placeholder', ['title' => 'Exams']);
    }
}
