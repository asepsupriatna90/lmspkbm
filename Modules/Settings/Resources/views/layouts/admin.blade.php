<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PKBM LMS + CBT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white p-6 fixed h-screen overflow-y-auto">
            <div class="mb-8">
                <h2 class="text-2xl font-bold">PKBM THI</h2>
                <p class="text-slate-400 text-sm">Settings Panel</p>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('settings.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->route()->getName() === 'settings.index' ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    Dashboard
                </a>
                <a href="{{ route('settings.profile.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'profile') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Profil
                </a>
                <a href="{{ route('settings.users.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'users') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2z" /></svg>
                    Pengguna & Role
                </a>
                <a href="{{ route('settings.website.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'website') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    Website
                </a>
                <a href="{{ route('settings.learning.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'learning') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-6.002-4.5-10.747-10-10.747z" /></svg>
                    Pembelajaran
                </a>
                <a href="{{ route('settings.exam.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'exam') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2m4-4l2 2M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                    Ujian (CBT)
                </a>
                <a href="{{ route('settings.integration.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'integration') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.658 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>
                    Integrasi
                </a>
                <a href="{{ route('settings.backup.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'backup') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7v6m0 0v6m0-6h6m0 0h6M5 12a7 7 0 1114 0 7 7 0 01-14 0z" /></svg>
                    Backup & Restore
                </a>
                <a href="{{ route('settings.system.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ str_contains(request()->url(), 'system') ? 'bg-blue-600' : '' }}">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /></svg>
                    Sistem
                </a>
            </nav>

            <hr class="my-6 border-slate-700">

            <div class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition text-sm">
                    ← Kembali ke Dashboard
                </a>
                <a href="{{ route('logout') }}" class="block px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-800 rounded-lg transition text-sm" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
