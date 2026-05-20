<?php

namespace Modules\SystemUpdate\Services;

use Modules\SystemUpdate\Entities\SystemUpdateAudit;
use Illuminate\Support\Facades\Log;

class OrchestratorService
{
    protected $git;
    protected $backup;
    protected $atomic;
    protected $rollback;

    public function __construct(GitUpdateService $git, BackupService $backup, AtomicDeployService $atomic, RollbackService $rollback)
    {
        $this->git = $git;
        $this->backup = $backup;
        $this->atomic = $atomic;
        $this->rollback = $rollback;
        $this->logPath = storage_path('app/system_update/logs.jsonl');
        if (! is_dir(dirname($this->logPath))) {
            @mkdir(dirname($this->logPath), 0755, true);
        }
    }

    /**
     * Prepare a release: download, verify signature, stage, and create backups.
     * This method is safe and does not perform the final swap.
     * Returns info array with keys: 'artifact', 'staged', 'backups'
     */
    public function prepareAndStage(string $tagOrUrl): array
    {
        if (! config('system_update.enabled', false)) {
            throw new \RuntimeException('System updates are disabled in configuration.');
        }

        $releasesPath = storage_path('app/system_update/releases');
        if (! is_dir($releasesPath)) {
            @mkdir($releasesPath, 0755, true);
        }

        $artifactPath = $releasesPath . DIRECTORY_SEPARATOR . basename($tagOrUrl);
        // ensure unique filename when tag provided
        if (! preg_match('/\.(zip|tar|gz)$/i', $artifactPath)) {
            $artifactPath = $releasesPath . DIRECTORY_SEPARATOR . 'release-' . time() . '.zip';
        }

        // Download artifact (may throw)
        $this->git->downloadRelease($tagOrUrl, $artifactPath);
        $this->logEvent('downloaded', ['tag' => $tagOrUrl, 'artifact' => $artifactPath]);

        // Verify signature conservatively; if verification fails, throw
        $verified = $this->git->verifySignature($artifactPath);
        if (! $verified) {
            throw new \RuntimeException('Release signature verification failed or not available.');
        }

        // Stage archive into a release folder
        $staged = $this->atomic->stageArchive($artifactPath);
        $this->logEvent('staged', ['staged' => $staged, 'artifact' => $artifactPath]);

        // Create backups (db + storage) into a timestamped folder
        $backupDir = storage_path('app/system_update/backups/backup-' . time());
        @mkdir($backupDir, 0755, true);
        $db = $this->backup->createDatabaseBackup($backupDir);
        $storage = $this->backup->createStorageBackup($backupDir);
        $this->logEvent('backup_created', ['dir' => $backupDir, 'database' => $db, 'storage' => $storage]);

        return [
            'artifact' => $artifactPath,
            'staged' => $staged,
            'backups' => ['database' => $db, 'storage' => $storage, 'dir' => $backupDir],
        ];
    }

    /**
     * Perform final atomic swap of a staged path into live application.
     * This is a destructive operation; keep guarded behind config and admin checks.
     */
    public function performAtomicSwap(string $stagedPath): bool
    {
        if (! config('system_update.enabled', false)) {
            throw new \RuntimeException('System updates are disabled in configuration.');
        }

        $this->logEvent('swap_started', ['staged' => $stagedPath]);
        $ok = $this->atomic->atomicSwap($stagedPath, base_path());
        $this->logEvent('swap_completed', ['staged' => $stagedPath, 'result' => $ok]);
        return $ok;
    }

    public function logEvent(string $event, array $data = [])
    {
        $this->appendAudit($event, $data);
    }

    protected function appendAudit(string $event, array $data = [])
    {
        $entry = array_merge(['time' => now()->toIso8601String(), 'event' => $event], $data);

        // Try to persist to DB audit table; fallback to file-based JSONL on failure.
        try {
            if (class_exists(SystemUpdateAudit::class)) {
                $payload = $entry;
                $userId = $payload['user_id'] ?? null;
                unset($payload['user_id']);
                SystemUpdateAudit::create([
                    'event' => $event,
                    'user_id' => $userId,
                    'data' => $payload,
                ]);
                return;
            }
        } catch (\Throwable $e) {
            // Log the error and continue to file-based fallback
            Log::warning('SystemUpdate: DB audit write failed: ' . $e->getMessage());
        }

        // Fallback: append to JSONL file
        file_put_contents($this->logPath, json_encode($entry, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}
