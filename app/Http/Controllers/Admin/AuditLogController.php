<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        if (!$user || !$user->canAccessAdminArea() || !$user->hasPermission('audit.view')) {
            abort(403);
        }

        $q = trim((string) $request->query('q', ''));
        $action = trim((string) $request->query('action', ''));

        $logs = ActivityLog::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('description', 'like', '%'.$q.'%')
                        ->orWhere('log_name', 'like', '%'.$q.'%')
                        ->orWhere('subject_type', 'like', '%'.$q.'%')
                        ->orWhere('causer_type', 'like', '%'.$q.'%');
                });
            })
            ->when($action !== '', fn ($query) => $query->where('description', 'like', $action.'%'))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'title' => 'Audit Log — Admin LANTANG.COM',
            'logs' => $logs,
            'q' => $q,
            'action' => $action,
        ]);
    }
}
