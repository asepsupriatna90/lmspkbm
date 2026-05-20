<?php

namespace Modules\SystemUpdate\Services;

class GitUpdateService
{
    public function checkLatest()
    {
        $config = config('system_update.github', []);
        $owner = $config['owner'] ?? null;
        $repo = $config['repo'] ?? null;
        if (! $owner || ! $repo) {
            return null;
        }

        $url = "https://api.github.com/repos/{$owner}/{$repo}/releases/latest";
        $opts = [
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: PKBM-Update-Agent",
                'timeout' => 10,
            ]
        ];

        $token = $config['token_env'] ? env('GITHUB_TOKEN') : env('GITHUB_TOKEN');
        if ($token) {
            $opts['http']['header'] .= "\r\nAuthorization: token {$token}";
        }

        $context = stream_context_create($opts);
        $body = @file_get_contents($url, false, $context);
        if (! $body) {
            return null;
        }

        $json = json_decode($body, true);
        if (! $json) {
            return null;
        }

        return [
            'version' => $json['tag_name'] ?? null,
            'notes' => $json['body'] ?? null,
            'published_at' => $json['published_at'] ?? null,
            'assets' => $json['assets'] ?? [],
            'commit' => $json['target_commitish'] ?? null,
        ];
    }

    public function downloadRelease(string $tagOrUrl, string $dest)
    {
        // Accept either a full URL to an asset or a tag name to resolve latest asset
        $url = $tagOrUrl;
        if (! filter_var($tagOrUrl, FILTER_VALIDATE_URL)) {
            $config = config('system_update.github', []);
            $owner = $config['owner'] ?? null;
            $repo = $config['repo'] ?? null;
            if (! $owner || ! $repo) {
                throw new \RuntimeException('Repository not configured for download.');
            }

            // Try to find release by tag and pick first asset
            $api = "https://api.github.com/repos/{$owner}/{$repo}/releases/tags/" . rawurlencode($tagOrUrl);
            $context = stream_context_create(['http' => ['header' => "User-Agent: PKBM-Update-Agent", 'timeout' => 10]]);
            $body = @file_get_contents($api, false, $context);
            if (! $body) {
                throw new \RuntimeException('Failed to resolve release for tag.');
            }
            $json = json_decode($body, true);
            if (empty($json['assets'][0]['browser_download_url'])) {
                throw new \RuntimeException('No release asset found for tag.');
            }
            $url = $json['assets'][0]['browser_download_url'];
        }

        if (! is_dir(dirname($dest))) {
            @mkdir(dirname($dest), 0755, true);
        }

        $opts = ['http' => ['header' => "User-Agent: PKBM-Update-Agent", 'timeout' => 30]];
        $token = config('system_update.github.token_env') ? env('GITHUB_TOKEN') : env('GITHUB_TOKEN');
        if ($token) {
            $opts['http']['header'] .= "\r\nAuthorization: token {$token}";
        }

        $context = stream_context_create($opts);
        $in = @fopen($url, 'r', false, $context);
        if (! $in) {
            throw new \RuntimeException('Failed to open release asset URL.');
        }

        $out = @fopen($dest, 'w');
        if (! $out) {
            fclose($in);
            throw new \RuntimeException('Failed to create destination file for download.');
        }

        while (! feof($in)) {
            $data = fread($in, 8192);
            if ($data === false) break;
            fwrite($out, $data);
        }

        fclose($in);
        fclose($out);

        return $dest;
    }

    public function verifySignature(string $artifactPath): bool
    {
        // If there is a .sig file next to the artifact, attempt verification using configured public key
        $sigPath = $artifactPath . '.sig';
        $pubKeyPath = env('SYSTEM_UPDATE_PUBLIC_KEY_PATH');

        if (! file_exists($sigPath)) {
            // No signature provided; conservative default is to return false to avoid blind install.
            return false;
        }

        if (! $pubKeyPath || ! file_exists($pubKeyPath)) {
            // Signature present but no public key configured — do not verify.
            return false;
        }

        $payload = file_get_contents($artifactPath);
        $signature = file_get_contents($sigPath);

        // Expect signature to be base64-encoded
        $rawSig = base64_decode(trim($signature));
        if ($rawSig === false) {
            return false;
        }

        $pubKey = openssl_pkey_get_public(file_get_contents($pubKeyPath));
        if (! $pubKey) {
            return false;
        }

        $ok = openssl_verify($payload, $rawSig, $pubKey, OPENSSL_ALGO_SHA256);
        openssl_free_key($pubKey);

        return $ok === 1;
    }
}
