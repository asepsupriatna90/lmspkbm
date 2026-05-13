<?php

namespace Modules\Settings\Services;

use App\User;

class PermissionService
{
    /**
     * Get all available roles
     */
    public function getAllRoles()
    {
        return [
            'super-admin' => 'Super Admin',
            'admin' => 'Administrator',
            'tutor' => 'Tutor',
            'pengawas' => 'Pengawas',
            'siswa' => 'Siswa',
            'operator' => 'Operator',
        ];
    }

    /**
     * Get role description
     */
    public function getRoleDescription($role)
    {
        $descriptions = [
            'super-admin' => 'Akses penuh ke seluruh sistem',
            'admin' => 'Administrator sistem yang dapat mengelola sebagian besar modul',
            'tutor' => 'Pengajar yang dapat membuat materi dan mengelola pembelajaran siswa',
            'pengawas' => 'Pengawas ujian yang dapat memonitor pelaksanaan ujian',
            'siswa' => 'Pelajar yang mengikuti pembelajaran dan ujian',
            'operator' => 'Operator yang mengelola data akademik',
        ];

        return $descriptions[$role] ?? 'Role tidak dikenal';
    }

    /**
     * Get role permissions
     */
    public function getRolePermissions($role)
    {
        $permissions = [
            'super-admin' => [
                'access_admin_panel',
                'manage_settings',
                'manage_users',
                'manage_roles',
                'view_reports',
                'backup_system',
                'manage_integrations',
            ],
            'admin' => [
                'access_admin_panel',
                'manage_academic',
                'manage_lms',
                'manage_cbt',
                'view_reports',
            ],
            'tutor' => [
                'access_learning_panel',
                'create_modules',
                'grade_assignments',
                'monitor_students',
            ],
            'pengawas' => [
                'access_exam_panel',
                'monitor_exams',
                'view_exam_reports',
            ],
            'siswa' => [
                'access_learning_portal',
                'submit_assignments',
                'take_exams',
            ],
            'operator' => [
                'access_admin_panel',
                'manage_academic_data',
                'view_reports',
            ],
        ];

        return $permissions[$role] ?? [];
    }

    /**
     * Assign role to user
     */
    public function assignRole(User $user, $role)
    {
        // Using simple role column assignment (Spatie not installed in current phases)
        $user->role = $role;
        $user->save();

        return true;
    }

    /**
     * Check if user has permission
     */
    public function hasPermission(User $user, $permission)
    {
        $userRole = $user->role ?? null;
        if (!$userRole) {
            return false;
        }

        $permissions = $this->getRolePermissions($userRole);
        return in_array($permission, $permissions, true);
    }
}
