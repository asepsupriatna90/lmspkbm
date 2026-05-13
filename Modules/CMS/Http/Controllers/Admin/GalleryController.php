<?php

namespace Modules\CMS\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CMS\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->paginate(10);
        return view('cms::admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('cms::admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'required|image|max:2048',
            'type' => 'required|string|max:50',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('gallery', 'public');
        }

        $validated['created_by'] = auth()->id();
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        Gallery::create($validated);

        return redirect()->route('admin.website.gallery.index')->with('success', 'Galeri berhasil dibuat');
    }

    public function edit(Gallery $gallery)
    {
        return view('cms::admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'type' => 'required|string|max:50',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('gallery', 'public');
        }

        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $gallery->update($validated);

        return redirect()->route('admin.website.gallery.index')->with('success', 'Galeri berhasil diperbarui');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.website.gallery.index')->with('success', 'Galeri berhasil dihapus');
    }
}
