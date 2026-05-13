<?php

namespace Modules\CMS\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\CMS\Models\Banner;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('order', 'asc')->paginate(10);
        return view('cms::admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('cms::admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image_url' => 'nullable|url',
            'link' => 'nullable|url',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'type' => 'required|in:hero,slider',
        ]);

        Banner::create($validated);

        return redirect()->route('admin.website.banners.index')->with('success', 'Banner berhasil dibuat');
    }

    public function edit(Banner $banner)
    {
        return view('cms::admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image_url' => 'nullable|url',
            'link' => 'nullable|url',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'type' => 'required|in:hero,slider',
        ]);

        $banner->update($validated);

        return redirect()->route('admin.website.banners.index')->with('success', 'Banner berhasil diperbarui');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('admin.website.banners.index')->with('success', 'Banner berhasil dihapus');
    }
}
