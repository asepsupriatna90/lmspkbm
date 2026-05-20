<?php

namespace Modules\CMS\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\CMS\Models\Post;
use Modules\CMS\Models\PostCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.admin');
    }

    public function index()
    {
        $posts = Post::orderBy('created_at','desc')->paginate(15);
        return view('cms::admin.posts.page', compact('posts'));
    }

    public function create()
    {
        $categories = PostCategory::all();
        return view('cms::admin.posts.page', array_merge(
            ['posts' => Post::orderBy('created_at','desc')->paginate(15)],
            ['categories' => $categories, 'openModal' => 'create']
        ));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'post_category_id' => 'nullable|exists:post_categories,id',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ]);

        // Handle slug
        $slug = $data['slug'] ?? Str::slug($data['title']);
        $original = $slug;
        $i = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }
        $data['slug'] = $slug;

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('cms/posts', 'public');
            $data['featured_image'] = $path;
        }

        $data['author_id'] = Auth::id() ?: 1;

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post = Post::create($data);

        return redirect(route('admin.cms.posts.index'))->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Post $post)
    {
        $categories = PostCategory::all();
        return view('cms::admin.posts.page', array_merge(
            ['posts' => Post::orderBy('created_at','desc')->paginate(15)],
            ['categories' => $categories, 'openModal' => 'edit', 'selectedPost' => $post]
        ));
    }

    public function update(\Illuminate\Http\Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:2048',
            'post_category_id' => 'nullable|exists:post_categories,id',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ]);

        if (!empty($data['slug']) && $data['slug'] !== $post->slug) {
            $slug = Str::slug($data['slug']);
            $original = $slug;
            $i = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        } elseif (empty($data['slug'])) {
            $slug = Str::slug($data['title']);
            $original = $slug;
            $i = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('cms/posts', 'public');
            $data['featured_image'] = $path;
        }

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post->update($data);

        return redirect(route('admin.cms.posts.index'))->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect(route('admin.cms.posts.index'))->with('success', 'Artikel dihapus.');
    }

    /**
     * Public show by slug
     */
    public function show(Post $post)
    {
        return view('cms::public.articles.show', compact('post'));
    }
}
