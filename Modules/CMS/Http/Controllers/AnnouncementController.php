<?php

namespace Modules\CMS\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\CMS\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.admin');
    }

    private function getAnnouncements()
    {
        return Announcement::latest('published_at')->paginate(15);
    }

    public function index()
    {
        $announcements = $this->getAnnouncements();
        return view('cms::admin.announcements.page', compact('announcements'));
    }

    public function create()
    {
        $announcements = $this->getAnnouncements();
        return view('cms::admin.announcements.page', compact('announcements'))->with('openModal', 'create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,event,urgent,maintenance',
            'priority' => 'required|in:low,normal,high',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ]);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Announcement::create($data);
        return redirect(route('admin.cms.announcements.index'))->with('success', 'Pengumuman dibuat.');
    }

    public function edit(Announcement $announcement)
    {
        $announcements = $this->getAnnouncements();
        return view('cms::admin.announcements.page', compact('announcements'))
            ->with('openModal', 'edit')
            ->with('selectedAnnouncement', $announcement);
    }

    public function update(\Illuminate\Http\Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:info,event,urgent,maintenance',
            'priority' => 'required|in:low,normal,high',
            'status' => 'required|in:draft,published,archived',
            'published_at' => 'nullable|date',
        ]);

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $announcement->update($data);
        return redirect(route('admin.cms.announcements.index'))->with('success', 'Pengumuman diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect(route('admin.cms.announcements.index'))->with('success', 'Pengumuman dihapus.');
    }

    public function publish(Announcement $announcement)
    {
        $announcement->update(['status' => 'published', 'published_at' => $announcement->published_at ?? now()]);
        return redirect(route('admin.cms.announcements.index'))->with('success', 'Pengumuman dipublikasikan.');
    }
}
