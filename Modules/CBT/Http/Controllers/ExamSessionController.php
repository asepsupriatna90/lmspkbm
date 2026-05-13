<?php

namespace Modules\CBT\Http\Controllers;

use App\Http\Controllers\Controller;

class ExamSessionController extends Controller
{
    public function index()
    {
        // TODO: Implement exam session flow in future phase.
        return view('cbt::placeholder', ['title' => 'Exam Sessions']);
    }
}
