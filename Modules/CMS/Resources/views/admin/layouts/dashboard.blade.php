<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Admin - PKBM THI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white">
            <div class="p-6 border-b border-slate-700">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">PKBM CMS</a>
            </div>
            
            <nav class="p-6 space-y-3">
                <a href="{{ route('admin.website.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Dashboard</a>
                <a href="{{ route('admin.website.articles.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Artikel</a>
                <a href="{{ route('admin.website.announcements.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Pengumuman</a>
                <a href="{{ route('admin.website.categories.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Kategori</a>
                <a href="{{ route('admin.website.pages.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Halaman</a>
                <a href="{{ route('admin.website.banners.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Banner</a>
                <a href="{{ route('admin.website.gallery.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-800">Galeri</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Topbar -->
            <header class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-slate-950">CMS Admin</h1>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-600">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-slate-600 hover:text-slate-900">Logout</button>
                    </form>
                </div>
            </header>

            <!-- Content -->
            <div class="p-6">
                @if(session('success'))
                    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
