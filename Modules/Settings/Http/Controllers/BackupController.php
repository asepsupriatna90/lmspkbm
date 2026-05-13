<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Settings\Http\Requests\BackupRestoreRequest as Request;
use Modules\Settings\Services\BackupService;
use Modules\Settings\Models\BackupHistory;

class BackupController extends Controller
{
    protected $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->middleware(['auth', 'role:admin']);
        $this->backupService = $backupService;
    }

    /**
     * Display backup management
     */
    public function index()
    {
        $backups = BackupHistory::latest()->paginate(10);
        $nextScheduledTime = $this->getNextScheduledBackupTime();

        return view('settings::admin.backup.index', [
            'title' => 'Backup & Restore',
            'backups' => $backups,
            'nextScheduledTime' => $nextScheduledTime,
        ]);
    }

    /**
     * Create manual backup
     */
    public function create()
    {
        try {
            $backup = $this->backupService->createBackup();

            return back()->with('success', 'Backup database berhasil dibuat: ' . $backup->filename);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }
    }

    /**
     * Download backup file
     */
    public function download(BackupHistory $backup)
    {
        return $this->backupService->downloadBackup($backup);
    }

    /**
     * Restore from backup
     */
    public function restore(Request $request, BackupHistory $backup)
    {
        $validated = $request->validated();

        try {
            $this->backupService->restoreBackup($backup);

            return back()->with('success', 'Database berhasil di-restore dari backup: ' . $backup->filename);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal restore backup: ' . $e->getMessage());
        }
    }

    /**
     * Delete backup
     */
    public function destroy(BackupHistory $backup)
    {
        $this->backupService->deleteBackup($backup);

        return back()->with('success', 'Backup berhasil dihapus.');
    }

    /**
     * Get next scheduled backup time
     */
    private function getNextScheduledBackupTime()
    {
        // TODO: Implement scheduled backup timing
        return null;
    }
}
