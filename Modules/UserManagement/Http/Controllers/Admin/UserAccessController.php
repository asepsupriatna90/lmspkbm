<?php

namespace Modules\UserManagement\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserAccessController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'isAdmin']);
    }

    public function index(Request $request)
    {
        $query = User::query()->latest();

        if ($search = trim((string) $request->get('search', ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($role = $request->get('role')) {
            $query->where('role', $role);
        }

        $users = $query->paginate(10)->appends($request->except('page'));
        $editingUser = null;
        $openCreateUserModal = old('form_type') === 'create_user';
        $openEditUserModal = false;

        if ($request->filled('edit')) {
            $editingUser = User::find((int) $request->get('edit'));
            $openEditUserModal = (bool) $editingUser;
        }

        $roleStats = [
            'admin' => User::where('role', 'admin')->count(),
            'tutor' => User::where('role', 'tutor')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
        ];

        return view('admin.users.admin.index', compact('users', 'roleStats', 'editingUser', 'openCreateUserModal', 'openEditUserModal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'form_type' => ['required', 'in:create_user'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'tutor', 'siswa'])],
            'status' => ['required', 'boolean'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'status' => (bool) $data['status'],
        ]);

        return redirect()
            ->route('admin.users.admin.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return redirect()->route('admin.users.admin.index', ['edit' => $user->id]);
    }

    public function update(Request $request, User $user)
    {
        $allowedRoles = ['admin', 'tutor', 'siswa'];

        $data = $request->validate([
            'role' => ['required', Rule::in($allowedRoles)],
            'status' => ['required', 'boolean'],
        ]);

        $currentUser = $request->user();

        if ($currentUser && $currentUser->id === $user->id) {
            return back()->with('error', 'Akun sendiri tidak dapat diubah dari halaman ini.');
        }

        if ($user->role === 'admin' && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun admin aktif.');
        }

        $user->update([
            'role' => $data['role'],
            'status' => (bool) $data['status'],
        ]);

        return redirect()
            ->route('admin.users.admin.index')
            ->with('success', 'Hak akses pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        $currentUser = $request->user();

        if ($currentUser && $currentUser->id === $user->id) {
            return back()->with('error', 'Akun sendiri tidak dapat dihapus.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu akun admin tersisa.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.admin.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    public function roles()
    {
        $roleDefinitions = [
            [
                'role' => 'admin',
                'label' => 'Admin',
                'description' => 'Akses penuh ke seluruh modul dan pengaturan sistem.',
            ],
            [
                'role' => 'tutor',
                'label' => 'Tutor',
                'description' => 'Akses pembelajaran, kelas, materi, dan penilaian tutor.',
            ],
            [
                'role' => 'siswa',
                'label' => 'Siswa',
                'description' => 'Akses pembelajaran, ujian, dan progres belajar pribadi.',
            ],
        ];

        $permissionMatrix = [
            ['fitur' => 'Dashboard', 'admin' => 'Ya', 'tutor' => 'Ya', 'siswa' => 'Ya'],
            ['fitur' => 'Website', 'admin' => 'Ya', 'tutor' => 'Tidak', 'siswa' => 'Tidak'],
            ['fitur' => 'Pembelajaran', 'admin' => 'Ya', 'tutor' => 'Ya', 'siswa' => 'Ya'],
            ['fitur' => 'Ujian', 'admin' => 'Ya', 'tutor' => 'Ya', 'siswa' => 'Ya'],
            ['fitur' => 'Pengaturan Sistem', 'admin' => 'Ya', 'tutor' => 'Terbatas', 'siswa' => 'Tidak'],
        ];

        return view('admin.settings.roles.index', compact('roleDefinitions', 'permissionMatrix'));
    }
}