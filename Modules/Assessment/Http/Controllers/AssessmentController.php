<?php

namespace Modules\Assessment\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AssessmentController extends Controller
{
    public function index()
    {
        // TODO: Implement assessment listing in future phase.
        return view('assessment::placeholder');
    }

    public function show($id)
    {
        // TODO: Implement assessment details in future phase.
        return view('assessment::placeholder');
    }

    public function create()
    {
        // TODO: Implement assessment creation in future phase.
        return view('assessment::placeholder');
    }

    public function store(Request $request)
    {
        // TODO: Implement assessment storage in future phase.
        return redirect()->route('assessment.index');
    }

    public function edit($id)
    {
        // TODO: Implement assessment editing in future phase.
        return view('assessment::placeholder');
    }

    public function update(Request $request, $id)
    {
        // TODO: Implement assessment update in future phase.
        return redirect()->route('assessment.index');
    }

    public function destroy($id)
    {
        // TODO: Implement assessment deletion in future phase.
        return redirect()->route('assessment.index');
    }
}