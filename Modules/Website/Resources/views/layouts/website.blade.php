<!DOCTYPE html>
<html lang="en" x-data="{ loginOpen: @json($showLoginModal ?? false) }" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PKBM LMS + CBT' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #f8fafc; color: #0f172a; }
        a { color: inherit; text-decoration: none; }
        .text-primary { color: #0f766e; }
        .bg-primary { background: #0f766e; }
        .bg-surface { background: #ffffff; }
        .shadow-soft { box-shadow: 0 24px 80px rgba(15, 23, 42, 0.08); }
        .button-primary { background: #0f766e; color: #ffffff; }
        .button-secondary { background: rgba(15, 118, 110, 0.08); color: #0f766e; }
    </style>

</head>
<body class="antialiased">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('website.home') }}" class="font-semibold text-xl text-primary">PKBM LMS</a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-700">
                <a href="{{ route('website.home') }}#home">Home</a>
                <a href="{{ route('website.about') }}">About</a>
                <a href="{{ route('website.features') }}">Features</a>
                <a href="{{ route('website.home') }}#announcements">Announcements</a>
                <a href="{{ route('website.contact') }}">Contact</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" @click.prevent="loginOpen = true" class="button-primary inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-semibold shadow-sm">Login</a>
            </div>
        </div>
    </header>

    <main class="relative"> 
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-surface">
        <div class="mx-auto max-w-7xl px-6 py-10 grid gap-6 md:grid-cols-3">
            <div>
                <p class="font-semibold text-slate-900">PKBM LMS + CBT</p>
                <p class="mt-3 text-sm text-slate-600">Modern digital school platform for tutors and learners with a clean public website and portal access.</p>
            </div>
            <div>
                <p class="font-semibold text-slate-900">Navigate</p>
                <div class="mt-3 flex flex-col gap-2 text-slate-600 text-sm">
                    <a href="{{ route('website.home') }}#home">Home</a>
                    <a href="{{ route('website.about') }}">About</a>
                    <a href="{{ route('website.features') }}">Features</a>
                    <a href="{{ route('website.home') }}#announcements">Announcements</a>
                    <a href="{{ route('website.contact') }}">Contact</a>
                </div>
            </div>
            <div>
                <p class="font-semibold text-slate-900">Connect</p>
                <p class="mt-3 text-sm text-slate-600">Email: info@pkbm-lms.id</p>
                <p class="mt-1 text-sm text-slate-600">Phone: +62 812 3456 7890</p>
            </div>
        </div>
    </footer>

    <div x-show="loginOpen" x-cloak class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center px-4 py-6">
        <div @click.outside="loginOpen = false" class="w-full max-w-2xl rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-primary">Portal Masuk</p>
                    <h2 class="mt-3 text-2xl font-semibold text-slate-900">Masuk ke portal PKBM</h2>
                </div>
                <button type="button" @click="loginOpen = false" class="text-slate-500 hover:text-slate-900">Close</button>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mt-8 grid gap-5">
                @csrf
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary focus:ring-2 focus:ring-primary/20" />
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 outline-none focus:border-primary focus:ring-2 focus:ring-primary/20" />
                </div>
                <div class="flex items-center justify-between text-sm text-slate-600">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-primary focus:ring-primary" />
                        Remember me
                    </label>
                </div>
                <button type="submit" class="button-primary rounded-2xl px-5 py-3 text-sm font-semibold">Masuk Sekarang</button>
            </form>
        </div>
    </div>
</body>
</html>
