<?php

namespace Modules\SystemUpdate\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\SystemUpdate\Services\VersionService;
use Modules\SystemUpdate\Services\GitUpdateService;
use Modules\SystemUpdate\Services\OrchestratorService;
use Illuminate\Support\Facades\Gate;

class SystemUpdateController extends Controller
{
    protected $versionService;
    protected $gitService;
    protected $orchestrator;

    public function __construct(VersionService $versionService, GitUpdateService $gitService, OrchestratorService $orchestrator)
    {
        $this->versionService = $versionService;
        $this->gitService = $gitService;
        $this->orchestrator = $orchestrator;
    }

    public function index()
    {
        $this->authorizeAccess();
        if (view()->exists('systemupdate::update.index')) {
            return view('systemupdate::update.index');
        }

        // Fallback for test environments or missing module view
        return response('Update Manager UI (view not installed)', 200);
    }

    public function check(Request $request)
    {
        $this->authorizeAccess();

        $current = $this->versionService->getCurrentVersion();
        $latest = $this->gitService->checkLatest();

        return response()->json([
            'current' => $current,
            'latest' => $latest,
        ]);
    }

    public function changelog(Request $request)
    {
        $this->authorizeAccess();
        // For now, return release notes from GitUpdateService if available
        $latest = $this->gitService->checkLatest();
        $notes = $latest['notes'] ?? null;
        return response()->json(['changelog' => $notes]);
    }

    public function run(Request $request)
    {
        $this->authorizeAccess();

        // Manual-run entrypoint. Guarded by config to avoid accidental updates.
        if (! config('system_update.enabled', false)) {
            return response()->json(['started' => false, 'message' => 'System updates are disabled in configuration.'], 202);
        }

        $tag = $request->input('tag');
        if (! $tag) {
            return response()->json(['error' => 'Missing "tag" parameter identifying release to apply.'], 400);
        }

        try {
            $info = $this->orchestrator->prepareAndStage($tag);
            // Log prepare event
            if (method_exists($this->orchestrator, 'logEvent')) {
                $this->orchestrator->logEvent('prepare_requested', ['tag' => $tag, 'admin' => auth()->id()]);
            }
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Prepare failed: ' . $e->getMessage()], 500);
        }

        $canSwap = config('system_update.allow_atomic_swap', false);

        // If the request explicitly requests a final swap and config allows it, perform it.
        if ($request->boolean('perform') && $canSwap) {
            if ($request->input('confirm') !== 'yes') {
                return response()->json(['error' => 'Atomic swap requires explicit confirm=yes parameter.'], 400);
            }

            try {
                if (method_exists($this->orchestrator, 'logEvent')) {
                    $this->orchestrator->logEvent('swap_requested', ['staged' => $info['staged'], 'admin' => auth()->id()]);
                }
                $this->orchestrator->performAtomicSwap($info['staged']);
                if (method_exists($this->orchestrator, 'logEvent')) {
                    $this->orchestrator->logEvent('swap_succeeded', ['staged' => $info['staged'], 'admin' => auth()->id()]);
                }
                return response()->json(['updated' => true, 'message' => 'Atomic swap completed.']);
            } catch (\Throwable $e) {
                // Attempt rollback using backups if available
                if (! empty($info['backups']['dir'])) {
                    try {
                        $this->orchestrator->rollback->restoreBackup($info['backups']['dir']);
                        if (method_exists($this->orchestrator, 'logEvent')) {
                            $this->orchestrator->logEvent('rollback_attempted', ['backup_dir' => $info['backups']['dir'], 'admin' => auth()->id()]);
                        }
                    } catch (\Throwable $rb) {
                        // swallow - report both errors
                    }
                }
                return response()->json(['error' => 'Atomic swap failed: ' . $e->getMessage()], 500);
            }
        }

        // Return staging info to admin for review. No destructive operations performed.
        return response()->json(['started' => true, 'staged' => $info['staged'], 'backups' => $info['backups'], 'can_swap' => $canSwap], 200);
    }

    protected function authorizeAccess()
    {
        if (! Gate::allows('manageSystemUpdate')) {
            abort(403);
        }
    }
}
