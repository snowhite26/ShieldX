<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Module;
use App\Models\Progress;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── KPI Cards ──────────────────────────────────────────────────────
        $totalEmployees = User::where('role', 'employee')->where('is_active', true)->count();
        $totalManagers  = User::where('role', 'manager')->where('is_active', true)->count();
        $activeModules  = Module::where('is_active', true)->count();

        $totalProgress     = Progress::count();
        $completedProgress = Progress::where('status', 'completed')->count();
        $completionRate    = $totalProgress > 0 ? round(($completedProgress / $totalProgress) * 100) : 0;

        // Employees with ≥1 overdue assignment not completed
        $overdueEmployees = User::where('role', 'employee')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('module_user')
                  ->join('modules', 'modules.id', '=', 'module_user.module_id')
                  ->whereColumn('module_user.user_id', 'users.id')
                  ->where(function ($q2) {
                      $q2->where('module_user.due_date', '<', now())
                         ->orWhere(function ($q3) {
                             $q3->whereNull('module_user.due_date')
                                ->where('modules.deadline', '<', now());
                         });
                  })
                  ->whereNotExists(function ($q2) {
                      $q2->select(DB::raw(1))
                         ->from('progress')
                         ->whereColumn('progress.user_id', 'module_user.user_id')
                         ->whereColumn('progress.module_id', 'module_user.module_id')
                         ->where('progress.status', 'completed');
                  });
            })
            ->count();

        // ── Chart 1 : Donut — status breakdown ──────────────────────────────
        $statusCounts = Progress::selectRaw('status, COUNT(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        $statusBreakdown = [
            'not_started' => (int) ($statusCounts['not_started'] ?? 0),
            'in_progress' => (int) ($statusCounts['in_progress'] ?? 0),
            'completed'   => (int) ($statusCounts['completed']   ?? 0),
            'failed'      => (int) ($statusCounts['failed']      ?? 0),
        ];

        // ── Chart 2 : Bar — avg completion per module ───────────────────────
        $moduleCompletion = Module::where('is_active', true)
            ->withAvg('progress as avg_completion', 'completion_rate')
            ->orderBy('order')
            ->get(['id', 'title'])
            ->map(fn ($m) => [
                'title' => $m->title,
                'rate'  => round((float) ($m->avg_completion ?? 0)),
            ])
            ->values();

        // ── Chart 3 : Line — monthly completions, last 6 months ─────────────
        $monthlyRaw = Progress::where('status', 'completed')
            ->where('completed_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(completed_at, '%Y-%m') as ym, COUNT(*) as c")
            ->groupBy('ym')
            ->pluck('c', 'ym');

        $monthlyCompletions = collect(range(5, 0))->map(function ($i) use ($monthlyRaw) {
            $d = now()->subMonths($i);
            return [
                'label' => $d->translatedFormat('M Y'),
                'count' => (int) ($monthlyRaw[$d->format('Y-m')] ?? 0),
            ];
        });

        // ── Chart 4 : Bar — top 5 employees by completed modules ────────────
        $topEmployees = User::where('role', 'employee')
            ->withCount(['progress as completed_count' => fn ($q) => $q->where('status', 'completed')])
            ->orderByDesc('completed_count')
            ->take(5)
            ->get(['id', 'name'])
            ->map(fn ($u) => [
                'name'  => $u->name,
                'count' => (int) $u->completed_count,
            ]);

        // ── Tables ──────────────────────────────────────────────────────────
        $recentUsers   = User::whereIn('role', ['employee', 'manager'])->latest()->take(6)->get();
        $activeModList = Module::where('is_active', true)->latest()->take(5)->get();
        $activityLogs  = ActivityLog::with('user:id,name')->latest('created_at')->take(10)->get();

        $stats = [
            'totalEmployees'   => $totalEmployees,
            'totalManagers'    => $totalManagers,
            'activeModules'    => $activeModules,
            'completionRate'   => $completionRate,
            'overdueEmployees' => $overdueEmployees,
        ];

        return view('pages.admin.dashboard', compact(
            'stats', 'recentUsers', 'activeModList', 'activityLogs',
            'statusBreakdown', 'moduleCompletion', 'monthlyCompletions', 'topEmployees'
        ));
    }
}
