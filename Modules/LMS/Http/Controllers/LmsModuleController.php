<?php

namespace Modules\LMS\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Academic\Models\Kelas;
use Modules\Academic\Models\Subject;
use Modules\LMS\Models\LearningModule;
use Modules\LMS\Http\Requests\StoreModuleRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LmsModuleController extends Controller
{
    public function index()
    {
        $modules = LearningModule::with(['kelas', 'subject'])->orderBy('order')->get();

            return view('lms::admin.modules.index', [
                'title' => 'Learning Modules',
                'modules' => $modules,
            ]);
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('lms::admin.modules.create', [
            'title' => 'Tambah Modul',
            'kelas' => $kelas,
            'subjects' => $subjects,
        ]);
    }

    public function store(StoreModuleRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        $data['created_by'] = $request->user()->id;
        $data['order'] = $data['order'] ?? 1;
        $data['is_mandatory'] = $request->boolean('is_mandatory', true);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $hasMapping = DB::table('classroom_subjects')
            ->where('classroom_id', $data['classroom_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('status', 'active')
            ->exists();

        if (!$hasMapping) {
            return back()->withInput()->withErrors(['subject_id' => 'Mapel ini belum terhubung ke kelas yang dipilih.']);
        }

        LearningModule::create($data);

        return redirect()->route('admin.pembelajaran.modules.index')->with('success', 'Modul berhasil dibuat.');
    }

    public function edit($id)
    {
        $module = LearningModule::findOrFail($id);
        $kelas = Kelas::orderBy('nama')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('lms::admin.modules.edit', [
            'title' => 'Edit Modul',
            'module' => $module,
            'kelas' => $kelas,
            'subjects' => $subjects,
        ]);
    }

    public function update(StoreModuleRequest $request, $id)
    {
        $module = LearningModule::findOrFail($id);

        $data = $request->validated();

        $data['is_mandatory'] = $request->boolean('is_mandatory', true);
        $data['slug'] = Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? ($module->published_at ?? now()) : null;

        $hasMapping = DB::table('classroom_subjects')
            ->where('classroom_id', $data['classroom_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('status', 'active')
            ->exists();

        if (!$hasMapping) {
            return back()->withInput()->withErrors(['subject_id' => 'Mapel ini belum terhubung ke kelas yang dipilih.']);
        }

        $module->update($data);

        return redirect()->route('admin.pembelajaran.modules.index')->with('success', 'Modul diperbarui.');
    }

    public function destroy($id)
    {
        $module = LearningModule::findOrFail($id);
        $module->delete();

        return redirect()->route('admin.pembelajaran.modules.index')->with('success', 'Modul dihapus.');
    }
}
