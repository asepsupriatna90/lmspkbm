<?php

namespace Modules\Settings\Services;

use Modules\Settings\Models\BackupHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Process\Process;

class BackupService
{
    protected $backupPath;

    public function __construct()
    {
        $this->backupPath = storage_path('backups');
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    /**
     * Create manual backup
     */
    public function createBackup($type = 'manual')
    {
        try {
            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $filepath = $this->backupPath . '/' . $filename;

            $this->dumpDatabase($filepath);

            $fileSize = filesize($filepath);
            $databaseSize = $this->getDatabaseSize();

            $backup = BackupHistory::create([
                'filename' => $filename,
                'file_path' => $filepath,
                'file_size' => $fileSize,
                'database_size' => $databaseSize,
                'status' => 'completed',
                'backup_type' => $type,
                'created_by' => Auth::id(),
                'notes' => 'Backup dibuat pada ' . now(),
            ]);

            return $backup;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Dump database to SQL file
     */
    private function dumpDatabase($filepath)
    {
        $host = env('DB_HOST');
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        $command = "mysqldump -h {$host} -u {$username}" .
            ($password ? " -p{$password}" : "") .
            " {$database} > {$filepath}";

        exec($command);

        if (!file_exists($filepath)) {
            throw new \Exception('Gagal membuat backup database');
        }
    }

    /**
     * Get database size
     */
    private function getDatabaseSize()
    {
        $database = env('DB_DATABASE');

        $result = DB::select("
            SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size
            FROM information_schema.TABLES
            WHERE table_schema = '{$database}'
        ");

        return isset($result[0]) ? ($result[0]->size * 1024 * 1024) : 0;
    }

    /**
     * Download backup file
     */
    public function downloadBackup(BackupHistory $backup)
    {
        $filepath = $backup->file_path;

        if (!file_exists($filepath)) {
            throw new \Exception('File backup tidak ditemukan');
        }

        return response()->download($filepath, $backup->filename);
    }

    /**
     * Restore from backup
     */
    public function restoreBackup(BackupHistory $backup)
    {
        try {
            $filepath = $backup->file_path;

            if (!file_exists($filepath)) {
                throw new \Exception('File backup tidak ditemukan');
            }

            $host = env('DB_HOST');
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');

            $command = "mysql -h {$host} -u {$username}" .
                ($password ? " -p{$password}" : "") .
                " {$database} < {$filepath}";

            exec($command);

            $backup->update(['status' => 'restored', 'notes' => 'Database di-restore pada ' . now()]);

            return true;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Delete backup
     */
    public function deleteBackup(BackupHistory $backup)
    {
        if (file_exists($backup->file_path)) {
            unlink($backup->file_path);
        }

        $backup->delete();
    }
}
