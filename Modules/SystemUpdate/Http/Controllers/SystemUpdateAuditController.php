<?php

namespace Modules\SystemUpdate\Http\Controllers;

use Illuminate\Http\Request;
use Modules\SystemUpdate\Entities\SystemUpdateAudit;

class SystemUpdateAuditController
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 25);
        $audits = [];
        try {
            if (class_exists(SystemUpdateAudit::class)) {
                $audits = SystemUpdateAudit::orderBy('created_at', 'desc')->paginate($perPage);
            }
        } catch (\Throwable $e) {
            // swallow and present empty list; the Orchestrator already logs fallback
            $audits = collect([]);
        }

        return view('systemupdate::update.audits.index', compact('audits'));
    }
}
