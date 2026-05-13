<?php

namespace Modules\LMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\LMS\Http\Requests\StoreMaterialRequest;
use Modules\LMS\Models\LearningModule;
use Modules\LMS\Models\Material;

class MaterialController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Material::class);

        $materials = Material::with('module')->orderBy('order')->get();

        return view('lms::admin.materials.index', compact('materials'));
    }

    public function create()
    {
        $this->authorize('create', Material::class);

        $modules = LearningModule::orderBy('order')->get();
        return view('lms::admin.materials.create', compact('modules'));
    }

    public function store(StoreMaterialRequest $request)
    {
        $this->authorize('create', Material::class);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('lms/materials', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = (string) $file->getSize();
            $data['mime_type'] = $file->getMimeType();
        }

        $data['uploaded_by'] = $request->user()->id;
        $data['is_downloadable'] = $request->boolean('is_downloadable', false);
        $data['order'] = $data['order'] ?? 1;
        $data['summary'] = $data['summary'] ?? null;
        $data['content'] = $data['content'] ?? null;
        $data['metadata'] = $data['metadata'] ?? null;

        Material::create($data);

        return redirect()->route('admin.pembelajaran.materials.index')->with('success', 'Material created');
    }

    public function edit($id)
    {
        $material = Material::findOrFail($id);
        $this->authorize('update', $material);

        $modules = LearningModule::orderBy('order')->get();
        return view('lms::admin.materials.edit', compact('material', 'modules'));
    }

    public function update(StoreMaterialRequest $request, $id)
    {
        $material = Material::findOrFail($id);
        $this->authorize('update', $material);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }

            $file = $request->file('file');
            $path = $file->store('lms/materials', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = (string) $file->getSize();
            $data['mime_type'] = $file->getMimeType();
        }

        $data['is_downloadable'] = $request->boolean('is_downloadable', false);
        $data['order'] = $data['order'] ?? $material->order ?? 1;
        $data['summary'] = $data['summary'] ?? null;
        $data['content'] = $data['content'] ?? null;
        $data['metadata'] = $data['metadata'] ?? null;

        $material->update($data);

        return redirect()->route('admin.pembelajaran.materials.index')->with('success', 'Material updated');
    }

    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        $this->authorize('delete', $material);

        $material->delete();

        return redirect()->route('admin.pembelajaran.materials.index')->with('success', 'Material deleted');
    }
}
