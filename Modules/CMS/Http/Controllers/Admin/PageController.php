<?php

namespace Modules\CMS\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CMS\Models\Page;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('created_at', 'desc')->paginate(10);
        return view('cms::admin.pages.page', compact('pages'));
    }

    public function create()
    {
        return view('cms::admin.pages.page', array_merge(
            ['pages' => Page::orderBy('created_at', 'desc')->paginate(10)],
            ['openModal' => 'create']
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('pages', 'public');
        }

        Page::create($validated);

        return redirect()->route('admin.cms.pages.index')->with('success', 'Halaman berhasil dibuat');
    }

    public function edit(Page $page)
    {
        return view('cms::admin.pages.page', array_merge(
            ['pages' => Page::orderBy('created_at', 'desc')->paginate(10)],
            ['openModal' => 'edit', 'selectedPage' => $page]
        ));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('pages', 'public');
        }

        $page->update($validated);

        return redirect()->route('admin.cms.pages.index')->with('success', 'Halaman berhasil diperbarui');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.cms.pages.index')->with('success', 'Halaman berhasil dihapus');
    }
}
