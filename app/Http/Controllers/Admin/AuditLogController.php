<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $q = AuditLog::query()->with('user')->latest();

        if ($request->filled('action')) {
            $q->where('action', $request->action);
        }

        if ($request->filled('entity_type')) {
            $q->where('entity_type', $request->entity_type);
        }

        if ($request->filled('user_id')) {
            $q->where('user_id', $request->user_id);
        }

        $logs = $q->paginate(20)->withQueryString();

        // Dropdown filters
        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $types = AuditLog::select('entity_type')->distinct()->orderBy('entity_type')->pluck('entity_type');

        return view('admin.audit_logs.index', compact('logs','actions','types'));
    }
}