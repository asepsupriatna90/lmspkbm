<?php

namespace Modules\SystemUpdate\Services;

class VersionService
{
    protected $versionFile;

    public function __construct(string $versionFile = null)
    {
        $this->versionFile = $versionFile ?? base_path('version.json');
    }

    public function getCurrentVersion(): ?array
    {
        if (!file_exists($this->versionFile)) {
            return null;
        }

        return json_decode(file_get_contents($this->versionFile), true);
    }

    public function writeVersion(array $data): bool
    {
        return (bool) file_put_contents($this->versionFile, json_encode($data, JSON_PRETTY_PRINT));
    }
}
