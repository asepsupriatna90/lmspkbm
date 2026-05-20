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
        return view('cms::admin.galleries.page', compact('galleries'));
    }

    public function create()
    {
        return view('cms::admin.galleries.page', array_merge(
            ['galleries' => Gallery::orderBy('created_at', 'desc')->paginate(10)],
            ['openModal' => 'create']
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'type' => 'required|string|max:50',
            'status' => 'required|in:draft,published',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('galleries', 'public');
        }

        $validated['created_by'] = auth()->id();
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $gallery = Gallery::create($validated);

        // Handle multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('galleries', 'public');
                $gallery->galleryImages()->create([
                    'image' => $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.cms.gallery.index')->with('success', 'Galeri berhasil dibuat');
    }

    public function edit(Gallery $gallery)
    {
        return view('cms::admin.galleries.page', array_merge(
            ['galleries' => Gallery::orderBy('created_at', 'desc')->paginate(10)],
            ['openModal' => 'edit', 'selectedGallery' => $gallery]
        ));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'type' => 'required|string|max:50',
            'status' => 'required|in:draft,published',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('galleries', 'public');
        }

        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        $gallery->update($validated);

        // Handle multiple images - replace existing
        if ($request->hasFile('images')) {
            // Delete existing images
            $gallery->galleryImages()->delete();

            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('galleries', 'public');
                $gallery->galleryImages()->create([
                    'image' => $path,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('admin.cms.gallery.index')->with('success', 'Galeri berhasil diperbarui');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.cms.gallery.index')->with('success', 'Galeri berhasil dihapus');
    }
}
