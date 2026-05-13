<?php

namespace Modules\Assessment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class GradeController extends Controller
{
    public function index()
    {
        // TODO: Implement grade listing in future phase.
        return view('assessment::placeholder');
    }

    public function show($id)
    {
        // TODO: Implement grade details in future phase.
        return view('assessment::placeholder');
    }

    public function create()
    {
        // TODO: Implement grade creation in future phase.
        return view('assessment::placeholder');
    }

    public function store(Request $request)
    {
        // TODO: Implement grade storage in future phase.
        return redirect()->route('assessment.grades.index');
    }

    public function edit($id)
    {
        // TODO: Implement grade editing in future phase.
        return view('assessment::placeholder');
    }

    public function update(Request $request, $id)
    {
        // TODO: Implement grade update in future phase.
        return redirect()->route('assessment.grades.index');
    }

    public function destroy($id)
    {
        // TODO: Implement grade deletion in future phase.
        return redirect()->route('assessment.grades.index');
    }
}