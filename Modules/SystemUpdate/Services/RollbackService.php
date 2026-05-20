<?php

namespace Modules\SystemUpdate\Services;

class RollbackService
{
    protected $atomic;
    protected $backupService;

    public function __construct(AtomicDeployService $atomic, BackupService $backupService)
    {
        $this->atomic = $atomic;
        $this->backupService = $backupService;
    }

    /**
     * Restore a previous release directory to live
     * @param string $backupReleasePath Directory path previously saved as backup
     */
    public function restoreRelease(string $backupReleasePath): bool
    {
        if (! is_dir($backupReleasePath)) {
            throw new \RuntimeException('Backup release path does not exist.');
        }

        // Use atomicSwap to put backup into live application path
        return $this->atomic->atomicSwap($backupReleasePath, base_path());
    }

    /**
     * Restore DB + storage from a backup directory or archive
     */
    public function restoreBackup(string $backupPath): bool
    {
        return $this->backupService->restoreBackup($backupPath);
    }
}

