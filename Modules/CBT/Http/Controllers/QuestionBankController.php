<?php

namespace Modules\CBT\Http\Controllers;

use App\Http\Controllers\Controller;

class QuestionBankController extends Controller
{
    public function index()
    {
        // TODO: Implement question bank management in future phase.
        return view('cbt::placeholder', ['title' => 'Question Banks']);
    }
}
