<?php

namespace Modules\Settings\Services;

use Illuminate\Support\Facades\Storage;
use Modules\Settings\Models\BackupHistory;

class BackupService
{
    public function createBackup(): BackupHistory
    {
        $timestamp = now()->format('Ymd_His');
        $filename = 'backup_' . $timestamp . '.sql';
        $relativePath = 'backups/' . $filename;

        // Placeholder backup content for Phase 1 settings flow.
        Storage::disk('local')->put($relativePath, '-- PKBM backup placeholder generated at ' . now()->toDateTimeString());

        return BackupHistory::create([
            'filename' => $filename,
            'file_path' => $relativePath,
            'file_size' => (int) Storage::disk('local')->size($relativePath),
            'database_size' => 0,
            'status' => 'completed',
            'backup_type' => 'manual',
            'created_by' => optional(request()->user())->id,
            'notes' => 'Manual backup generated from settings panel.',
        ]);
    }

    public function downloadBackup(BackupHistory $backup)
    {
        if (! Storage::disk('local')->exists($backup->file_path)) {
            abort(404, 'File backup tidak ditemukan.');
        }

        return response()->download(storage_path('app/' . $backup->file_path), $backup->filename);
    }

    public function restoreBackup(BackupHistory $backup): void
    {
        if (! Storage::disk('local')->exists($backup->file_path)) {
            throw new \RuntimeException('File backup tidak ditemukan.');
        }

        $backup->update([
            'status' => 'restored',
            'notes' => 'Restore triggered from settings panel.',
        ]);
    }

    public function deleteBackup(BackupHistory $backup): void
    {
        if (Storage::disk('local')->exists($backup->file_path)) {
            Storage::disk('local')->delete($backup->file_path);
        }

        $backup->delete();
    }
}
