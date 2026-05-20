<?php
/**
 * LAYOUT SERVICE — Role-Based Layout Management
 *
 * Provides layout and component selection based on user role and feature gates.
 * Simplifies layout logic and centralizes role-based UI decisions.
 */

namespace App\Services;

use App\User;
use Illuminate\Support\Facades\Auth;

class LayoutService
{
    /**
     * Get navbar component based on user role
     *
     * @param User|null $user Optional user (defaults to auth()->user())
     * @return string Component name (e.g., 'navbar.admin')
     */
    public static function getNavbarComponent(?User $user = null): string
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return 'navbar';
        }

        $navbarMap = [
            'admin' => 'navbar.admin',
            'tutor' => 'navbar.tutor',
            'pengawas' => 'navbar.pengawas',
            'siswa' => 'navbar.student',
        ];

        return $navbarMap[$user->role] ?? 'navbar';
    }

    /**
     * Get sidebar component based on user role
     *
     * @param User|null $user
     * @return string Component name
     */
    public static function getSidebarComponent(?User $user = null): string
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return 'sidebar';
        }

        $sidebarMap = [
            'admin' => 'sidebar/admin',
            'tutor' => 'sidebar/tutor',
            'pengawas' => 'sidebar/pengawas',
            'siswa' => 'sidebar/student',
        ];

        return $sidebarMap[$user->role] ?? 'sidebar';
    }

    /**
     * Get layout name based on user role and context
     *
     * @param string $context 'app'|'auth'|'guest'
     * @param User|null $user
     * @return string Layout name
     */
    public static function getLayout(string $context = 'app', ?User $user = null): string
    {
        // For auth and guest contexts, don't use role-specific layouts
        if (in_array($context, ['auth', 'guest'])) {
            return "layouts.{$context}";
        }

        // For app context, all roles use the same layout (app.blade.php)
        // Role-specific UI is handled via navbar/sidebar components
        return 'layouts.app';
    }

    /**
     * Check if user is in a specific role
     *
     * @param string|array $roles
     * @param User|null $user
     * @return bool
     */
    public static function userHasRole($roles, ?User $user = null): bool
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return false;
        }

        $roles = is_array($roles) ? $roles : [$roles];
        return in_array($user->role, $roles);
    }

    /**
     * Get dashboard route for user role
     *
     * @param User|null $user
     * @return string Route name
     */
    public static function getDashboardRoute(?User $user = null): string
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return 'home';
        }

        $routeMap = [
            'admin' => 'admin.dashboard',
            'tutor' => 'tutor.dashboard',
            'pengawas' => 'pengawas.dashboard',
            'siswa' => 'siswa.dashboard',
        ];

        return $routeMap[$user->role] ?? 'dashboard';
    }

    /**
     * Get permission level for user
     *
     * @param User|null $user
     * @return int Permission level (0=guest, 1=student, 2=tutor, 3=pengawas, 4=admin)
     */
    public static function getPermissionLevel(?User $user = null): int
    {
        $user = $user ?? Auth::user();

        $permissionMap = [
            'admin' => 4,
            'pengawas' => 3,
            'tutor' => 2,
            'siswa' => 1,
        ];

        return $permissionMap[$user->role] ?? 0;
    }

    /**
     * Get color theme for user role (for UI theming)
     *
     * @param User|null $user
     * @return array ['primary' => 'blue', 'accent' => '...', ...]
     */
    public static function getRoleTheme(?User $user = null): array
    {
        $user = $user ?? Auth::user();

        $themeMap = [
            'admin' => ['primary' => 'blue', 'accent' => 'indigo', 'icon' => 'fas fa-shield'],
            'tutor' => ['primary' => 'green', 'accent' => 'emerald', 'icon' => 'fas fa-chalkboard'],
            'pengawas' => ['primary' => 'purple', 'accent' => 'violet', 'icon' => 'fas fa-eye'],
            'siswa' => ['primary' => 'cyan', 'accent' => 'sky', 'icon' => 'fas fa-user-graduate'],
        ];

        return $themeMap[$user->role] ?? $themeMap['siswa'];
    }
}
