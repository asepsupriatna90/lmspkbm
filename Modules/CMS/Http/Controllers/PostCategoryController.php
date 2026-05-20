<?php

namespace Modules\CMS\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\CMS\Models\PostCategory;
use Illuminate\Support\Str;

class PostCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.admin');
    }

    public function index()
    {
        $categories = PostCategory::orderBy('name')->paginate(20);
        return view('cms::admin.categories.page', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'description' => 'nullable|string',
        ]);

        $slug = $data['slug'] ?? Str::slug($data['name']);
        $original = $slug;
        $i = 1;
        while (PostCategory::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }
        $data['slug'] = $slug;

        PostCategory::create($data);
        return redirect()->route('admin.cms.categories.index')->with('success', 'Kategori dibuat.');
    }

    public function edit(PostCategory $category)
    {
        return view('cms::admin.categories.page', array_merge(
            ['categories' => PostCategory::orderBy('name')->paginate(20)],
            ['openModal' => 'edit', 'selectedCategory' => $category]
        ));
    }

    public function update(Request $request, PostCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'description' => 'nullable|string',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category->update($data);
        return redirect()->route('admin.cms.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(PostCategory $category)
    {
        $category->delete();
        return redirect()->route('admin.cms.categories.index')->with('success', 'Kategori dihapus.');
    }
}
