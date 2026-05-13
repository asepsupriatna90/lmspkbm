<?php

namespace Modules\CBT\Http\Controllers;

use App\Http\Controllers\Controller;

class ExamResultController extends Controller
{
    public function index()
    {
        // TODO: Implement exam result display in future phase.
        return view('cbt::placeholder', ['title' => 'Exam Results']);
    }
}
