<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view-activity-logs');

        $activeModule = $request->query('module', 'all');
        if ($activeModule !== 'all' && ! array_key_exists($activeModule, ActivityLog::MODULES)) {
            $activeModule = 'all';
        }

        $counts = ActivityLog::selectRaw('module, COUNT(*) as total')
            ->groupBy('module')
            ->pluck('total', 'module')
            ->toArray();

        $totalAll = array_sum($counts);

        $query = ActivityLog::with('user')->orderByDesc('created_at')->orderByDesc('id');

        if ($activeModule !== 'all') {
            $query->where('module', $activeModule);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('description', 'ilike', "%{$search}%")
                    ->orWhere('action', 'ilike', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'ilike', "%{$search}%"));
            });
        }

        $logs = $query->paginate(30)->withQueryString();

        return view('admin.activity-logs', [
            'logs'         => $logs,
            'modules'      => ActivityLog::MODULES,
            'activeModule' => $activeModule,
            'counts'       => $counts,
            'totalAll'     => $totalAll,
        ]);
    }
}