<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\SystemSettingsRequest as Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Modules\Settings\Services\SettingService;

class SystemController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->settingService = $settingService;
    }

    /**
     * Display system settings
     */
    public function index()
    {
        $settings = $this->settingService->getGroupedSettings('system');
        $systemInfo = $this->getSystemInfo();

        return view('settings::admin.system.index', [
            'title' => 'Pengaturan Sistem',
            'settings' => $settings,
            'systemInfo' => $systemInfo,
        ]);
    }

    /**
     * Update system settings
     */
    public function update(Request $request)
    {
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $this->settingService->set($key, $value, 'system');
        }

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    /**
     * Clear cache
     */
    public function clearCache()
    {
        try {
            Cache::flush();
            Artisan::call('cache:clear');

            return back()->with('success', 'Cache sistem berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus cache: ' . $e->getMessage());
        }
    }

    /**
     * Clear logs
     */
    public function clearLogs()
    {
        try {
            $logPath = storage_path('logs');
            if (is_dir($logPath)) {
                foreach (glob($logPath . '/*.log') as $file) {
                    unlink($file);
                }
            }

            return back()->with('success', 'Log sistem berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus logs: ' . $e->getMessage());
        }
    }

    /**
     * Get system information
     */
    private function getSystemInfo()
    {
        return [
            'laravel_version' => app()->version(),
            'php_version' => phpversion(),
            'database' => env('DB_CONNECTION', 'unknown'),
            'app_environment' => env('APP_ENV', 'unknown'),
            'cache_driver' => env('CACHE_DRIVER', 'file'),
            'queue_driver' => env('QUEUE_CONNECTION', 'sync'),
            'disk_usage' => $this->getDiskUsage(),
        ];
    }

    /**
     * Get disk usage
     */
    private function getDiskUsage()
    {
        $diskFreeSpace = disk_free_space('/');
        $diskTotalSpace = disk_total_space('/');
        $percentUsed = ($diskTotalSpace - $diskFreeSpace) / $diskTotalSpace * 100;

        return [
            'total' => $this->formatBytes($diskTotalSpace),
            'free' => $this->formatBytes($diskFreeSpace),
            'used' => $this->formatBytes($diskTotalSpace - $diskFreeSpace),
            'percent_used' => round($percentUsed, 2),
        ];
    }

    /**
     * Format bytes to human-readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
