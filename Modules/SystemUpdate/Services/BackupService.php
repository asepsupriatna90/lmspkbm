<?php

namespace Modules\SystemUpdate\Services;

class BackupService
{
    public function createDatabaseBackup(string $destPath): string
    {
        // Ensure destination dir
        if (! is_dir(dirname($destPath))) {
            @mkdir(dirname($destPath), 0755, true);
        }

        $connection = env('DB_CONNECTION', 'mysql');

        // Only support mysql for now
        if ($connection !== 'mysql') {
            throw new \RuntimeException('Only MySQL dumps are supported by BackupService at this time.');
        }

        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');

        if (! $database || ! $username) {
            throw new \RuntimeException('Database credentials not configured for backup.');
        }

        $dumpFile = rtrim($destPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'database.sql';

        // Build mysqldump command
        $cmd = sprintf('mysqldump --single-transaction --quick --lock-tables=false -h %s -P %s -u %s %s', escapeshellarg($host), escapeshellarg($port), escapeshellarg($username), escapeshellarg($database));
        if ($password !== null && $password !== '') {
            // Use MYSQL_PWD environment variable to avoid exposing password in process list
            $env = ['MYSQL_PWD' => $password];
        } else {
            $env = [];
        }

        $fullCmd = $cmd . ' > ' . escapeshellarg($dumpFile);

        $result = null;
        if (! empty($env)) {
            foreach ($env as $k => $v) {
                putenv("{$k}={$v}");
            }
        }

        exec($fullCmd, $output, $result);

        if ($result !== 0) {
            throw new \RuntimeException('mysqldump failed or is not available on the system.');
        }

        return $dumpFile;
    }

    public function createStorageBackup(string $destPath): string
    {
        if (! is_dir(dirname($destPath))) {
            @mkdir(dirname($destPath), 0755, true);
        }

        $zipPath = rtrim($destPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'storage.zip';

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Could not create storage archive.');
        }

        $paths = [storage_path('app/public'), public_path('uploads')];

        foreach ($paths as $path) {
            if (! is_dir($path)) {
                continue;
            }
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path));
            foreach ($files as $file) {
                if (! $file->isFile()) continue;
                $filePath = $file->getRealPath();
                $relative = ltrim(str_replace(base_path(), '', $filePath), DIRECTORY_SEPARATOR);
                $zip->addFile($filePath, $relative);
            }
        }

        $zip->close();

        return $zipPath;
    }

    public function restoreBackup(string $backupPath): bool
    {
        // Accept either a directory containing database.sql and storage.zip, or a zip file
        if (is_dir($backupPath)) {
            $dbFile = rtrim($backupPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'database.sql';
            $storageZip = rtrim($backupPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'storage.zip';
        } else {
            // assume single zip archive
            $storageZip = $backupPath;
            $dbFile = null;
        }

        // Restore files
        if ($storageZip && file_exists($storageZip)) {
            $zip = new \ZipArchive();
            if ($zip->open($storageZip) === true) {
                // Extract to base_path so relative paths match those archived
                $zip->extractTo(base_path());
                $zip->close();
            } else {
                throw new \RuntimeException('Failed to open storage archive for restore.');
            }
        }

        // Restore DB if provided
        if ($dbFile && file_exists($dbFile)) {
            $connection = env('DB_CONNECTION', 'mysql');
            if ($connection !== 'mysql') {
                throw new \RuntimeException('Only MySQL restore is supported by BackupService at this time.');
            }

            $host = env('DB_HOST', '127.0.0.1');
            $port = env('DB_PORT', '3306');
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');

            if (! $database || ! $username) {
                throw new \RuntimeException('Database credentials not configured for restore.');
            }

            $cmd = sprintf('mysql -h %s -P %s -u %s %s', escapeshellarg($host), escapeshellarg($port), escapeshellarg($username), escapeshellarg($database));
            if ($password !== null && $password !== '') {
                putenv("MYSQL_PWD={$password}");
            }

            $fullCmd = $cmd . ' < ' . escapeshellarg($dbFile);
            exec($fullCmd, $out, $res);
            if ($res !== 0) {
                throw new \RuntimeException('mysql restore failed or mysql client not available.');
            }
        }

        return true;
    }
}
