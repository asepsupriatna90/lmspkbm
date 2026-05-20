<?php

namespace Modules\SystemUpdate\Services;

class AtomicDeployService
{
    protected $releasesPath;

    public function __construct()
    {
        $this->releasesPath = storage_path('app/system_update/releases');
        if (! is_dir($this->releasesPath)) {
            @mkdir($this->releasesPath, 0755, true);
        }
    }

    /**
     * Stage an archive into a temporary release directory and return path
     */
    public function stageArchive(string $archivePath): string
    {
        $ts = time();
        $staging = $this->releasesPath . DIRECTORY_SEPARATOR . "staged-{$ts}";
        @mkdir($staging, 0755, true);

        $zip = new \ZipArchive();
        if ($zip->open($archivePath) !== true) {
            throw new \RuntimeException('Failed to open release archive.');
        }

        // Extract into staging folder
        $zip->extractTo($staging);
        $zip->close();

        return $staging;
    }

    /**
     * Atomically swap staged release into live application path
     * - $livePath should be base_path() for this app
     */
    public function atomicSwap(string $stagingPath, string $livePath = null): bool
    {
        $livePath = $livePath ?? base_path();

        // Ensure staging exists
        if (! is_dir($stagingPath)) {
            throw new \RuntimeException('Staging path does not exist for atomic swap.');
        }

        $releasesDir = dirname($stagingPath);

        $backupPath = $releasesDir . DIRECTORY_SEPARATOR . 'previous-' . time();

        // Move current live to backup
        $tempLive = $releasesDir . DIRECTORY_SEPARATOR . 'live-temp-' . time();

        // Attempt a rename of live to temp location (platform dependent)
        if (! @rename($livePath, $tempLive)) {
            // If rename fails (e.g., Windows with open handles), attempt copy as fallback (conservative)
            $this->recursiveCopy($livePath, $tempLive);
            $this->rrmdir($livePath);
        }

        // Move staged into live path
        if (! @rename($stagingPath, $livePath)) {
            // fallback to copy
            $this->recursiveCopy($stagingPath, $livePath);
            $this->rrmdir($stagingPath);
        }

        // Move previous live to backupPath
        @rename($tempLive, $backupPath);

        return true;
    }

    protected function recursiveCopy(string $src, string $dst)
    {
        $dir = opendir($src);
        @mkdir($dst, 0755, true);
        while(false !== ( $file = readdir($dir)) ) {
            if (($file != '.') && ($file != '..')) {
                if (is_dir($src . '/' . $file)) {
                    $this->recursiveCopy($src . '/' . $file, $dst . '/' . $file);
                }
                else {
                    copy($src . '/' . $file, $dst . '/' . $file);
                }
            }
        }
        closedir($dir);
    }

    protected function rrmdir($dir)
    {
        if (! is_dir($dir)) return;
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = "$dir/$file";
            if (is_dir($path)) {
                $this->rrmdir($path);
            } else {
                @unlink($path);
            }
        }
        @rmdir($dir);
    }
}
