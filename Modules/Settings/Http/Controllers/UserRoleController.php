<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use App\User;
use Modules\Settings\Services\PermissionService;

class UserRoleController extends Controller
{
    protected $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->permissionService = $permissionService;
    }

    /**
     * Display user and role management
     */
    public function index()
    {
        $users = User::paginate(15);
        $roles = ['admin', 'tutor', 'pengawas', 'siswa'];

        return view('settings::admin.users.index', [
            'title' => 'Pengguna & Role',
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * Update user role
     */
    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,tutor,pengawas,siswa',
        ]);

        // Use simple role string assignment (no spatie dependency)
        $user->role = $validated['role'];
        $user->save();

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    /**
     * Toggle user activation
     */
    public function toggleActive(Request $request, User $user)
    {
        $user->update([
            'status' => $request->input('status', 'active') === 'active' ? 'active' : 'inactive',
        ]);

        return back()->with('success', 'Status pengguna berhasil diubah.');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
