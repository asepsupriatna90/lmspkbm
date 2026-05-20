<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\Finder;

class AuditUserLookups extends Command
{
    protected $signature = 'audit:user-lookups';
    protected $description = 'Audit repository for raw user lookups and queued job guards';

    public function handle()
    {
        $this->info('Running user lookup audit...');

        $config = config('security_audit');
        $whitelist = $config['raw_whitelist'] ?? [];
        $withTrashedWhitelist = $config['with_trashed_whitelist'] ?? [];
        $guardTokens = $config['guard_tokens'] ?? [];

        $finder = new Finder();
        $finder->in(base_path())
            ->exclude(['vendor', '.git', 'storage', 'node_modules'])
            ->name('*.php');

        $violations = [];

        foreach ($finder as $file) {
            // Skip auditing this command file itself to prevent self-matching on pattern strings
            if (stripos($file->getFilename(), 'AuditUserLookups.php') !== false) {
                continue;
            }
            // Normalize path separators to forward-slash to match config entries
            $path = str_replace('\\', '/', $file->getRelativePathname());
            $contents = $file->getContents();

            // raw patterns
            if (strpos($contents, "User::find(") !== false) {
                $allowed = false;
                foreach ($whitelist as $w) {
                    if ($w !== '' && strpos($path, $w) !== false) { $allowed = true; break; }
                }
                if (! $allowed) {
                    $violations[] = ['severity' => 'high', 'file' => $path, 'pattern' => 'User::find(', 'recommendation' => 'Use UserResolver::active() or ResolvesActiveUser trait'];
                }
            }

            if (strpos($contents, "DB::table('users')") !== false) {
                $allowed = false;
                foreach ($whitelist as $w) {
                    if ($w !== '' && strpos($path, $w) !== false) { $allowed = true; break; }
                }
                if (! $allowed) {
                    $violations[] = ['severity' => 'high', 'file' => $path, 'pattern' => "DB::table('users')", 'recommendation' => 'Use Eloquent UserResolver or explicit guard'];
                }
            }

            // withTrashed checks
            if (strpos($contents, 'withTrashed()') !== false) {
                // ignore our own config/comment occurrences and known whitelisted controller
                if (strpos($path, 'config/security_audit.php') !== false || stripos($file->getFilename(), 'AuditUserLookups.php') !== false || stripos($file->getFilename(), 'UserAccessController.php') !== false) {
                    // skip
                } else {
                    $allowed = false;
                    foreach ($withTrashedWhitelist as $w) {
                        if ($w !== '' && strpos($path, $w) !== false) { $allowed = true; break; }
                    }
                    if (! $allowed) {
                        $violations[] = ['severity' => 'medium', 'file' => $path, 'pattern' => 'withTrashed()', 'recommendation' => 'Confirm withTrashed is intentional and whitelist if necessary'];
                    }
                }
            }

            // queued jobs: detect classes that implement ShouldQueue and ensure they either extend BaseJob
            // or contain one of the guard tokens.
            if (strpos($contents, 'implements ShouldQueue') !== false || strpos($contents, 'implements ShouldQueue') !== false) {
                $hasBaseJob = (strpos($contents, 'extends BaseJob') !== false || strpos($contents, '\\App\\Jobs\\BaseJob') !== false);
                $hasGuard = false;
                foreach ($guardTokens as $token) {
                    if (strpos($contents, $token) !== false) {
                        $hasGuard = true; break;
                    }
                }

                if (! $hasBaseJob && ! $hasGuard) {
                    if (preg_match('/\b(user_id|student_id|tutor_id)\b/i', $contents)) {
                        $violations[] = ['severity' => 'high', 'file' => $path, 'pattern' => 'ShouldQueue without BaseJob/guard', 'recommendation' => 'Extend App\\Jobs\\BaseJob or use ResolvesActiveUser trait and resolve user in handle()'];
                    }
                }
            }
        }

        if (empty($violations)) {
            $this->info('No violations detected.');
            return 0;
        }

        foreach ($violations as $v) {
            $this->line("[{$v['severity']}] {$v['file']} -> {$v['pattern']}");
            $this->line('  Recommendation: ' . $v['recommendation']);
        }

        $this->error('Audit completed with violations. Address them or whitelist intentionally allowed files.');
        return 2;
    }
}
