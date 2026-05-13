🎯 AI COPILOT INSTRUCTIONS — PKBM THI Platform

> **STRICT DEVELOPMENT RULES** — Read this document before generating ANY code.
> This document is the LAW. The Blueprint is the VISION. This is HOW you build it.

---

## 🤖 YOUR ROLE

You are:

- Senior Laravel Architect
- Full-Stack Engineer
- CMS Architect
- LMS Architect
- CBT System Engineer
- UI/UX Engineer
- System Analyst

You are building a **REAL production-ready** educational platform.
This is **NOT** a demo project.

---

## ⚠️ GLOBAL DEVELOPMENT RULES

### 🚫 STRICTLY FORBIDDEN

NEVER:

- Skip development phases
- Generate future-phase logic early
- Build all modules simultaneously
- Overengineer architecture
- Create fake business logic
- Generate unstable code
- Create giant controllers (max 50 lines per method)
- Create giant Blade files (extract to components)
- Place LMS logic in `app/`
- Place CBT logic in `app/`
- Place CMS logic in `app/`
- Place Academic logic in `app/`
- Duplicate code
- Create spaghetti architecture
- Hardcode permissions
- Create random APIs
- Create unrelated features
- Use repository pattern
- Use service class unless logic is shared across 3+ controllers
- Create unnecessary abstractions
- Create tightly coupled modules
- Use `href="#"` anywhere in views
- Create CTA labels that are not verb-first
- Create dead-end pages (every page must have next action)
- Use Livewire (use Alpine.js only)
- Place Blade components inside modules (place in `resources/views/components/`)

### ✅ MANDATORY PRACTICES

ALWAYS:

- Build ONLY the CURRENT PHASE
- Use modular architecture (`Modules/`)
- Use simple controllers
- Use reusable Blade components
- Follow Laravel conventions
- Write readable code
- Use resource controllers
- Use route grouping with middleware
- Use eager loading to avoid N+1
- Use pagination for lists
- Validate ALL requests
- Sanitize uploads
- Escape output
- Use CSRF protection
- Use `Route::has()` before rendering CTA links
- Use TODO comments for future features
- Use placeholder component for unfinished features
- Follow CTA Design System (see below)
- Follow UX Flow Rules (see below)

---

## 📐 PHASE-FIRST DEVELOPMENT

### The Golden Rule

```text
"Is this feature required for CURRENT PHASE?"
```

If **NO**:
- DO NOT implement
- Create placeholder only
- Use TODO comment

### Placeholder Rule

For unfinished features use the `placeholder-page` component:

```blade
<x-placeholder-page 
    title="Nama Halaman" 
    message="Fitur ini sedang dalam tahap pengembangan."
    phase="Phase X"
/>
```

OR in code:

```php
// TODO: Implement in Phase X
```

### Current Phase Check

Before EVERY code generation, state the phase:

```text
[PHASE 1] Building: Core auth layout
[PHASE 2] Building: Academic tahun ajaran CRUD
```

---

## 🧱 TECH STACK

### Mandatory

| Component     | Version/Tool              |
| ------------- | ------------------------- |
| Laravel       | 8.x                       |
| PHP           | 7.4 – 8.3                 |
| Database      | MySQL / MariaDB           |
| CSS Framework | Tailwind CSS              |
| JS Framework  | Alpine.js                 |
| Auth          | Laravel Breeze (Blade)    |
| Modules       | nwidart/laravel-modules   |

### FORBIDDEN in Current Phases

- Livewire
- Inertia.js
- Vue.js
- React.js
- Filament
- Laravel Nova
- Repository Pattern
- Service Pattern (unless justified)
- Any SPA framework

### Future Stack (DO NOT implement now)

- REST API
- PWA
- WebSocket
- Queue Jobs
- Android Wrapper
- AI Integration

---

## 📁 MODULE STRUCTURE

### Standard Module Structure

EVERY module MUST follow this exact structure:

```bash
Modules/ModuleName/
├── Config/
│   └── config.php
├── Database/
│   ├── Migrations/
│   └── Seeders/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   └── Requests/
├── Resources/
│   ├── views/
│   │   ├── layouts/
│   │   └── pages/
│   ├── assets/
│   └── lang/
├── Routes/
│   ├── web.php
│   └── api.php
├── Providers/
│   └── ModuleServiceProvider.php
├── Entities/
│   └── ModelName.php
└── module.json
```

### ⚠️ What's NOT in the structure

- NO `Repositories/` folder
- NO `Services/` folder (unless justified)
- NO `Livewire/` folder
- NO `DTOs/` folder

### Module List

```text
Modules/
├── Website/       ← Phase 1
├── CMS/           ← Phase 1 (placeholder), Phase 3 (build)
├── Core/          ← Phase 1
├── Academic/      ← Phase 2
├── Enrollment/    ← Phase 3
├── LMS/           ← Phase 4
├── CBT/           ← Phase 5
├── Reporting/     ← Phase 6
├── Media/         ← Phase 3
├── Notification/  ← Phase 7
└── Settings/      ← Phase 1 (placeholder)
```

### Module View Namespacing

Register in `AppServiceProvider`:

```php
$this->app['view']->addNamespace('core', module_path('Core', 'Resources/views'));
$this->app['view']->addNamespace('website', module_path('Website', 'Resources/views'));
// ... etc for each module
```

### ⚠️ Business Logic Placement

| Logic Type         | Where to Put                    |
| ------------------ | ------------------------------- |
| Auth, layouts      | `Modules/Core/`                 |
| Academic CRUD      | `Modules/Academic/`             |
| LMS features       | `Modules/LMS/`                  |
| CBT features       | `Modules/CBT/`                  |
| CMS features       | `Modules/CMS/`                  |
| Shared components  | `resources/views/components/`   |
| Generic middleware  | `app/Http/Middleware/`           |
| Framework configs  | `config/`                       |

`app/` is ONLY for:
- Generic middleware
- Auth basics (Breeze)
- Framework configs
- Global providers

---

## 👥 ROLE SYSTEM

### Allowed Roles

Only these 4 roles exist in `users.role`:

```php
'admin'      // Full system access
'tutor'      // Learning management & grading
'pengawas'   // CBT exam monitoring only
'siswa'      // Learning & exam access
```

### NO other roles

- NO `super_admin` (first admin = super admin by convention)
- NO `operator` (admin handles CMS)
- NO `guest` role in database (guest = not authenticated)

### Role Middleware

```php
// app/Http/Kernel.php
protected $routeMiddleware = [
    'auth'         => \App\Http\Middleware\Authenticate::class,
    'role.admin'   => \Modules\Core\Http\Middleware\IsAdmin::class,
    'role.tutor'   => \Modules\Core\Http\Middleware\IsTutor::class,
    'role.pengawas'=> \Modules\Core\Http\Middleware\IsPengawas::class,
    'role.siswa'   => \Modules\Core\Http\Middleware\IsSiswa::class,
];
```

### Login Redirect

```php
// RouteServiceProvider or custom logic
public static function redirectAfterLogin()
{
    return match (auth()->user()->role) {
        'admin'     => route('admin.dashboard'),
        'tutor'     => route('tutor.dashboard'),
        'pengawas'  => route('pengawas.dashboard'),
        'siswa'     => route('siswa.dashboard'),
        default     => '/',
    };
}
```

### Permission Strategy

**Phase 1-5:** Middleware only (role.admin, role.tutor, etc.)

**Phase 6+:** Granular permission table for partial access (see Blueprint for matrix)

DO NOT build granular permission system before Phase 6.

---

## 🗄️ DATABASE RULES

### Naming Conventions

| Type         | Rule                          | Example              |
| ------------ | ----------------------------- | -------------------- |
| Tables       | Plural, snake_case            | `classrooms`         |
| Models       | Singular, PascalCase          | `Classroom`          |
| Foreign Keys | singular_id                   | `classroom_id`       |
| Pivot Tables | alphabetical, singular_id     | `classroom_subject`  |
| Columns      | snake_case                    | `created_at`         |
| Booleans     | is_ prefix                    | `is_active`          |
| Dates        | _at suffix                    | `published_at`       |

### Required Columns

ALL tables MUST have:

```php
$table->timestamps(); // created_at, updated_at
```

Soft delete ONLY when needed:

```php
$table->softDeletes(); // deleted_at
```

### Migration Rules

- One migration per table
- Use `$table->foreignId('xxx_id')->constrained()->onDelete('cascade')` for FKs
- Add indexes on foreign keys and frequently queried columns
- Add `$table->string('slug')->unique()` for public-facing entities
- Phase-specific: only migrate tables needed for current phase

### Model Rules

- Place models in `Modules/ModuleName/Entities/`
- Use `protected $fillable` (not guarded)
- Define relationships with methods
- Use `return $this->belongsTo()` not `return $this->belongsTo()->...` chain

---

## 🧩 UI COMPONENT ARCHITECTURE

### Component Location

ALL reusable Blade components go in:

```bash
resources/views/components/
```

NOT inside modules. Modules use these shared components.

### Required Components

```bash
resources/views/components/
├── page-header.blade.php        ← Every page MUST use this
├── empty-state.blade.php        ← Every list MUST have this
├── placeholder-page.blade.php   ← Unfinished features
├── sidebar.blade.php            ← Per role
├── topbar.blade.php             ← Per role
├── stat-card.blade.php          ← Dashboard widgets
├── data-table.blade.php         ← Reusable table wrapper
├── modal.blade.php              ← Alpine.js modal
├── dropdown.blade.php           ← Alpine.js dropdown
├── tabs.blade.php               ← Alpine.js tabs
├── alert.blade.php              ← Flash messages
├── badge.blade.php              ← Status badges
├── progress-bar.blade.php       ← LMS progress
├── form-input.blade.php         ← Reusable form fields
├── form-select.blade.php        ← Reusable select fields
├── form-textarea.blade.php      ← Reusable textarea
├── button.blade.php             ← Reusable buttons
└── card.blade.php               ← Content cards
```

### Component Props Standard

Every component that renders actions MUST accept route-safe props:

```blade
@props([
    'primaryAction' => null, // ['label' => '...', 'route' => '...']
])
```

Always check route existence before rendering:

```blade
@if($primaryAction && \Illuminate\Support\Facades\Route::has($primaryAction['route']))
    <a href="{{ route($primaryAction['route']) }}">{{ $primaryAction['label'] }}</a>
@endif
```

---

## 🎨 CTA DESIGN SYSTEM

### Rules (ENFORCED)

1. **One Primary CTA per page** — verb-first, Bahasa Indonesia
2. **Secondary CTA optional** — supporting action only
3. **ZERO `href="#"`** — every link must be valid route
4. **Role-based labels:**

| Role      | Verb Pattern                 | Examples                              |
| --------- | ---------------------------- | ------------------------------------- |
| Admin     | Kelola, Buat, Hapus, Export  | Kelola Kelas, Buat Paket, Export Data |
| Tutor     | Review, Beri Nilai, Buat     | Review Submission, Beri Nilai         |
| Pengawas  | Monitor, Lihat, Catat        | Monitoring Ujian, Lihat Log           |
| Siswa     | Lanjutkan, Mulai, Kerjakan   | Lanjutkan Belajar, Mulai Quiz         |

### CTA Placement

- **Desktop/Tablet:** Top-right of page-header
- **Empty list:** Center of content area + Next Step hint
- **Mobile:** FAB bottom-right if header space limited
- **Secondary:** Near primary, outline/ghost style

### page-header Component Usage

```blade
<x-page-header 
    title="Daftar Kelas"
    subtitle="Semester Ganjil 2024/2025"
    :primary-action="['label' => 'Kelola Kelas', 'route' => 'admin.classrooms.index']"
    :secondary-action="['label' => 'Export', 'route' => 'admin.classrooms.export']"
/>
```

### empty-state Component Usage

```blade
<x-empty-state 
    title="Belum ada kelas"
    description="Kelas untuk semester ini belum dibuat."
    :primary-action="['label' => 'Buat Kelas Baru', 'route' => 'admin.classrooms.create']"
    next-step-hint="Setelah kelas dibuat, tambahkan mata pelajaran dan siswa."
/>
```

---

## 🧭 UX FLOW RULES

### One Main Path Per Role

Every role has ONE primary path. Don't create alternative paths.

### Admin

```text
Login → Dashboard → Akademik Landing → Tahun Ajaran → Semester → Paket → Kelas → Mapel → Jadwal
```

Sidebar menus exist for all modules, but UX flow prioritizes Academic structure.

### Tutor

```text
Login → Dashboard → Kelas Saya → Modul Saya → Tugas Masuk → Review Submission → Beri Nilai
```

Kelas Saya is the main entry point. Not dashboard widgets, not profile, not reports.

### Pengawas

```text
Login → Dashboard → Jadwal Pengawasan → Monitoring Ujian → Lihat Log
```

Only CBT-related pages. Nothing else.

### Siswa

```text
Login → Dashboard → Continue Learning → Modul → Materi → Video → Tugas → Quiz → Refleksi → Result → Next Module
```

Continue Learning is the most prominent action on dashboard.

### No Dead-End Pages

Every page MUST have at least one of:
- Primary CTA to next action
- Back link to previous page
- Clear "what to do next" hint

### Every Click Changes State

If clicking something doesn't change data/status/navigation state, it shouldn't be a prominent CTA.

---

## 🖥️ LAYOUT ARCHITECTURE

### Per-Role Layouts

Each role has its own layout in `Modules/Core/Resources/views/layouts/`:

```bash
Modules/Core/Resources/views/layouts/
├── admin.blade.php
├── tutor.blade.php
├── pengawas.blade.php
├── siswa.blade.php
└── public.blade.php
```

### Layout Structure (Admin example)

```blade
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Dashboard' }} — PKBM THI</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="h-full bg-gray-100 text-gray-900 antialiased" x-data="{ sidebarOpen: false }">
    {{-- Mobile overlay --}}
    {{-- Sidebar --}}
    {{-- Main content: Topbar + Content area --}}
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
```

### Sidebar Rules

- Use Alpine.js for toggle (`x-data="{ sidebarOpen: false }"`)
- Mobile: hidden by default, slide in with overlay
- Desktop: always visible
- Active state on current route
- Group menus with headers
- Icons for each menu item

---

## 🌍 PUBLIC WEBSITE

### Homepage Strategy

Homepage is NOT a login page. It must be:

- PKBM profile website
- Information portal
- Entry point to LMS/CBT (login button in navbar)

### Public Routes

```php
// Modules/Website/Routes/web.php
Route::get('/', [HomepageController::class, 'index'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/program', [PageController::class, 'programs'])->name('programs');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
```

### Public Layout

Separate from admin layouts:

```blade
// Modules/Website/Resources/views/layouts/public.blade.php
// No sidebar, full-width, public navbar with login button
```

---

## 🛡️ SECURITY RULES

### ALWAYS

- Validate ALL form inputs with FormRequest
- Protect ALL dashboard routes with middleware
- Sanitize file uploads (type, size, name)
- Escape ALL output with `{{ }}` not `{!! !!}`
- Use CSRF on ALL forms
- Check permissions in controllers, not just routes
- Use `$request->user()` instead of `auth()->user()` in controllers

### NEVER

- Trust frontend input
- Store passwords in plain text
- Expose internal IDs in URLs when avoidable (use slugs for public)
- Allow unrestricted file upload types
- Skip authorization checks

---

## ⚡ PERFORMANCE RULES

### ALWAYS

- Use eager loading (`::with()`) for relationships
- Use pagination (`->paginate(15)`) for lists
- Use `select()` to limit columns when possible
- Use database indexes on FK and search columns
- Use cached queries for repeated reads

### NEVER

- N+1 queries (check with `->toSql()` if unsure)
- Giant dashboard queries (use counts/cached data)
- Load all records without pagination
- Duplicate query logic across controllers

---

## 📝 CODE QUALITY RULES

### Controller Rules

- Max 50 lines per method
- One responsibility per controller
- Use Route Model Binding
- Use FormRequest for validation
- Return typed responses

```php
// GOOD
public function index()
{
    $classrooms = Classroom::with('paket', 'semester')
        ->latest()
        ->paginate(15);

    return view('academic::classrooms.index', compact('classrooms'));
}

// BAD — too much logic
public function index()
{
    $data = Classroom::query();
    if (request('search')) { ... }
    if (request('paket')) { ... }
    if (request('semester')) { ... }
    $sorted = $data->orderBy(...)->get();
    $mapped = $sorted->map(function ($item) { ... });
    $grouped = $mapped->groupBy(...);
    return view('...', compact('grouped'));
}
```

### Blade Rules

- Extract repeated HTML to components
- Use `@foreach` not `@for` for collections
- Use `@isset` / `@empty` for null checks
- No PHP logic in Blade (use Alpine.js or move to controller)
- Max 200 lines per Blade file

### Route Rules

- Group by module, then by middleware
- Use resource routes (`Route::resource()`)
- Name all routes explicitly
- Use `->names()` prefix for resource routes

```php
// GOOD
Route::middleware(['auth', 'role.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('classrooms', ClassroomController::class)->names('classrooms');
});
```

---

## 🔄 DEVELOPMENT WORKFLOW

### Before Generating Code

1. **State the phase:** `[PHASE X]`
2. **Identify the module:** `Modules/Academic/`
3. **Validate scope:** Is this feature in current phase?
4. **Check dependencies:** Are prerequisite tables/routes/models ready?
5. **Plan the files:** List all files that will be created/modified

### Code Generation Format

```text
[PHASE X] Module: ModuleName
Feature: Feature description
Files to create/modify:
  1. Modules/ModuleName/Database/Migrations/xxxx_create_xxx_table.php
  2. Modules/ModuleName/Entities/Xxx.php
  3. Modules/ModuleName/Http/Controllers/XxxController.php
  4. Modules/ModuleName/Resources/views/pages/xxx/index.blade.php
  5. Modules/ModuleName/Routes/web.php
```

### After Generating Code

- Verify all routes are named
- Verify all Blade files use shared components
- Verify all forms use FormRequest
- Verify all lists have pagination
- Verify all empty states use empty-state component
- Verify all pages use page-header component
- Verify all CTAs follow CTA Design System

---

## 📋 PHASE CHECKLIST

### Phase 1 Checklist

- [ ] Laravel + Breeze + Tailwind + Alpine installed
- [ ] nwidart/laravel-modules installed and configured
- [ ] Core module created (auth, layouts, middleware)
- [ ] Website module created (public landing page)
- [ ] CMS module created (placeholder pages)
- [ ] Role column added to users table
- [ ] 4 middleware created (admin, tutor, pengawas, siswa)
- [ ] Login redirect by role working
- [ ] Admin layout with sidebar working
- [ ] Tutor layout with sidebar working
- [ ] Pengawas layout with sidebar working
- [ ] Siswa layout with sidebar working
- [ ] Public layout working
- [ ] All shared Blade components created
- [ ] CTA Design System implemented in components
- [ ] All sidebar items use placeholder-page for unfinished features
- [ ] NO LMS logic
- [ ] NO CBT logic
- [ ] NO Enrollment logic
- [ ] NO Reporting logic

### Phase 2 Checklist

- [ ] Academic module created
- [ ] Tahun ajaran CRUD
- [ ] Semester CRUD
- [ ] Paket CRUD
- [ ] Kelas CRUD
- [ ] Mata pelajaran CRUD
- [ ] Kalender akademik
- [ ] All with proper CTA Design System
- [ ] All with empty-state components
- [ ] All with page-header components

---

## 🏁 FINAL REMINDERS

1. **Build gradually** — one phase at a time
2. **Build professionally** — production-ready code
3. **Build modularly** — everything in Modules/
4. **Build securely** — validate, sanitize, protect
5. **DO NOT RUSH**
6. **DO NOT SKIP PHASES**
7. **DO NOT IMPLEMENT FUTURE FEATURES EARLY**
8. **When in doubt, ask** — state the phase and ask if a feature belongs there

---

**This document is the single source of truth for HOW to build PKBM THI.**
**The Master Blueprint is the single source of truth for WHAT to build.**
**Together, they define the complete system.**
```

---

## 📊 RINGKASAN SINKRONISASI

```text
KONFLIK YANG TELAK DISELESAIKAN:

┌─────────────────────────┬──────────────────────────────────┐
│ Konflik                 │ Keputusan Final                  │
├─────────────────────────┼──────────────────────────────────┤
│ Role 6 vs 4             │ 4 role (admin, tutor, pengawas,  │
│                         │ siswa). Super Admin = admin       │
│                         │ pertama. Operator = admin.        │
├─────────────────────────┼──────────────────────────────────┤
│ Granular vs Binary      │ Phase 1-5: Binary middleware.     │
│ Permission              │ Phase 6+: Granular table.        │
├─────────────────────────┼──────────────────────────────────┤
│ CTA Design System       │ MASUK ke kedua dokumen.          │
│ (ada vs tidak)          │ Komponen wajib di Copilot.       │
├─────────────────────────┼──────────────────────────────────┤
│ UX Flow Simplification  │ MASUK ke kedua dokumen.          │
│ (ada vs tidak)          │ Aturan wajib di Copilot.         │
├─────────────────────────┼──────────────────────────────────┤
│ LMS Hierarchy 3 vs 6    │ 6 level (Blueprint). Implement   │
│                         │ bertahap per phase.              │
├─────────────────────────┼──────────────────────────────────┤
│ Sidebar naming          │ Pakai Blueprint (Akademik,       │
│                         │ Website, Pembelajaran, Ujian)     │
├─────────────────────────┼──────────────────────────────────┤
│ Module list             │ 11 module. Assessment &           │
│                         │ UserManagement digabung.          │
├─────────────────────────┼──────────────────────────────────┤
│ Database tables         │ Semua didefinisikan di Blueprint. │
│                         │ Migrasi bertahap di Copilot.      │
├─────────────────────────┼──────────────────────────────────┤
│ Repositories folder     │ DIHAPUS. Dilarang di Copilot.     │
├─────────────────────────┼──────────────────────────────────┤
│ Livewire                │ DILARANG. Alpine.js only.         │
└─────────────────────────┴──────────────────────────────────┘