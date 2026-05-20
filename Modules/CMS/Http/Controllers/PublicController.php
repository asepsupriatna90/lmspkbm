<?php

namespace Modules\CMS\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\CMS\Models\Announcement;
use Modules\CMS\Models\Banner;
use Modules\CMS\Models\Gallery;
use Modules\CMS\Models\Page;
use Modules\CMS\Models\Post;
use Modules\LMS\Models\Assignment;
use Modules\LMS\Models\LearningModule;
use Modules\LMS\Models\Quiz;
use App\User;

class PublicController extends Controller
{
    public function home()
    {
        $heroBanner = Banner::active()->where('type', 'hero')->ordered()->first();
        $sliderBanners = Banner::active()->where('type', 'slider')->ordered()->take(3)->get();

        $featuredPosts = Post::published()->with('category')->recent()->take(3)->get();
        $latestAnnouncements = Announcement::published()->recent()->take(3)->get();

        $programPage = Page::published()->where('slug', 'program')->first();
        $aboutPage = Page::published()->where('slug', 'about')->first();
        $contactPage = Page::published()->where('slug', 'contact')->first();

        $stats = [
            'students' => User::where('role', 'siswa')->count(),
            'tutors' => User::where('role', 'tutor')->count(),
            'modules' => LearningModule::count(),
            'exams' => Quiz::count(),
        ];

        $programCards = collect([
            [
                'title' => 'Paket A',
                'description' => 'Program literasi dan numerasi dasar untuk pembelajaran fleksibel.',
                'route' => '#program',
            ],
            [
                'title' => 'Paket B',
                'description' => 'Pendalaman keterampilan dan materi menengah untuk siswa aktif.',
                'route' => '#program',
            ],
            [
                'title' => 'Paket C',
                'description' => 'Program lanjutan yang mengarah pada kesiapan kerja dan sertifikasi.',
                'route' => '#program',
            ],
        ]);

        $quickAccess = collect([
            ['title' => 'LMS Pembelajaran', 'description' => 'Akses modul dan materi belajar.'],
            ['title' => 'CBT Online', 'description' => 'Masuk ke ruang ujian digital.'],
            ['title' => 'Modul Belajar', 'description' => 'Lihat materi terstruktur.'],
            ['title' => 'Pengumuman', 'description' => 'Informasi sekolah terbaru.'],
            ['title' => 'Tutor', 'description' => 'Pantau pendamping pembelajaran.'],
            ['title' => 'Progress Belajar', 'description' => 'Lihat perkembangan belajar.'],
        ]);

        $features = collect([
            ['title' => 'LMS Online', 'description' => 'Pembelajaran modular dan progresif.'],
            ['title' => 'CBT Online', 'description' => 'Ujian digital berbasis token dan timer.'],
            ['title' => 'Dashboard Akademik', 'description' => 'Struktur akademik dan informasi kelas.'],
            ['title' => 'CMS Website', 'description' => 'Konten publik yang mudah dikelola.'],
            ['title' => 'Progress Tracking', 'description' => 'Pelacakan perkembangan belajar.'],
            ['title' => 'Mobile Learning', 'description' => 'Siap dipakai dari perangkat seluler.'],
        ]);

        $testimonials = collect([
            ['name' => 'Nadia', 'role' => 'Siswa', 'quote' => 'Portalnya rapi dan memudahkan saya belajar dari rumah.'],
            ['name' => 'Pak Asep', 'role' => 'Tutor', 'quote' => 'Penilaian dan materi terpusat membuat kerja tutor lebih efisien.'],
            ['name' => 'Rina', 'role' => 'Wali', 'quote' => 'Informasi sekolah dan progress belajar lebih mudah dipantau.'],
        ]);

        return view('cms::public.home', compact(
            'heroBanner',
            'sliderBanners',
            'featuredPosts',
            'latestAnnouncements',
            'programPage',
            'aboutPage',
            'contactPage',
            'stats',
            'programCards',
            'quickAccess',
            'features',
            'testimonials'
        ));
    }

    public function program()
    {
        $page = Page::published()->where('slug', 'program')->first();

        return view('cms::public.page', [
            'title' => 'Program PKBM',
            'heading' => 'Program PKBM',
            'page' => $page,
            'fallback' => 'Program Paket A, B, dan C dirancang untuk pembelajaran fleksibel dan bertahap.',
        ]);
    }

    public function about()
    {
        $page = Page::published()->where('slug', 'about')->first();

        return view('cms::public.page', [
            'title' => 'Tentang PKBM Smart Learning Platform',
            'heading' => 'Tentang PKBM Smart Learning Platform',
            'page' => $page,
            'fallback' => 'PKBM Smart Learning Platform adalah platform pendidikan alternatif yang mengutamakan pembelajaran fleksibel.',
        ]);
    }

    public function contact()
    {
        $page = Page::published()->where('slug', 'contact')->first();

        return view('cms::public.page', [
            'title' => 'Kontak PKBM Smart Learning Platform',
            'heading' => 'Kontak PKBM Smart Learning Platform',
            'page' => $page,
            'fallback' => 'Hubungi PKBM Smart Learning Platform melalui email, telepon, atau datang langsung ke kantor kami.',
        ]);
    }

    public function articlesIndex()
    {
        $posts = Post::published()->with('category')->recent()->paginate(9);

        return view('cms::public.articles.index', compact('posts'));
    }

    public function articleShow($slug)
    {
        $post = Post::published()->with('category', 'author')->where('slug', $slug)->firstOrFail();

        return view('cms::public.articles.show', compact('post'));
    }

    public function announcementsIndex()
    {
        $announcements = Announcement::published()->recent()->paginate(9);

        return view('cms::public.announcements.index', compact('announcements'));
    }

    public function announcementShow($id)
    {
        $announcement = Announcement::published()->findOrFail($id);

        return view('cms::public.announcements.show', compact('announcement'));
    }

    public function gallery()
    {
        $galleries = Gallery::published()->recent()->paginate(9);

        return view('cms::public.gallery', compact('galleries'));
    }
}
