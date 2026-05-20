<?php

namespace Modules\Academic\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Academic\Models\Subject;
use Modules\Academic\Http\Requests\SubjectRequest;

class SubjectController extends Controller
{
    protected function pageContext(): array
    {
        return [
            'subjects' => Subject::latest()->paginate(15),
        ];
    }

    public function index()
    {
        return view('academic::admin.subjects.page', $this->pageContext());
    }

    public function create()
    {
        return view('academic::admin.subjects.page', array_merge($this->pageContext(), [
            'openModal' => 'create',
        ]));
    }

    public function store(SubjectRequest $request)
    {
        $subject = Subject::create($request->validated());
        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(Subject $subject)
    {
        return view('academic::admin.subjects.page', array_merge($this->pageContext(), [
            'openModal' => 'show',
            'selectedSubject' => $subject,
        ]));
    }

    public function edit(Subject $subject)
    {
        return view('academic::admin.subjects.page', array_merge($this->pageContext(), [
            'openModal' => 'edit',
            'selectedSubject' => $subject,
        ]));
    }

    public function update(SubjectRequest $request, Subject $subject)
    {
        $subject->update($request->validated());
        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
