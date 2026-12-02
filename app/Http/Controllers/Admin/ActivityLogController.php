<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($qu) => $qu->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 20, 50], true)) {
            $perPage = 10;
        }

        $logs = $query->latest('created_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $recordedActions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->pluck('action')
            ->all();

        $allActionKeys = array_values(array_unique(array_merge(
            array_keys(ActivityLog::actionLabels()),
            $recordedActions
        )));

        $availableActions = [];
        foreach ($allActionKeys as $actionKey) {
            $availableActions[$actionKey] = ActivityLog::labelForAction($actionKey);
        }
        asort($availableActions);

        return view('admin.activity-logs.index', compact('logs', 'availableActions', 'perPage'));
    }
}
