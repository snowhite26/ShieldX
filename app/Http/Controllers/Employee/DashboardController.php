<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Progress;
use App\Models\QuizResult;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $modules = $user->modules()
            ->withPivot('assigned_at', 'due_date')
            ->with(['resources', 'quiz'])
            ->get();

        $progress = Progress::where('user_id', $user->id)
            ->get()
            ->keyBy('module_id');

        $notifications = Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->latest()
            ->take(5)
            ->get();

        // ── KPIs ────────────────────────────────────────────────────────────
        $total       = $modules->count();
        $completed   = $progress->where('status', 'completed')->count();
        $inProgress  = $progress->where('status', 'in_progress')->count();

        $avgQuizScore = (int) round((float) QuizResult::where('user_id', $user->id)->avg('score'));

        // Earliest upcoming deadline among modules not yet completed
        $nextDeadline = null;
        $daysLeft     = null;
        $candidates = $modules
            ->filter(fn ($m) => optional($progress->get($m->id))->status !== 'completed')
            ->map(fn ($m) => [
                'module'   => $m,
                'deadline' => $m->pivot->due_date
                    ? Carbon::parse($m->pivot->due_date)
                    : ($m->deadline ? Carbon::parse($m->deadline) : null),
            ])
            ->filter(fn ($r) => $r['deadline'] && $r['deadline']->isFuture())
            ->sortBy(fn ($r) => $r['deadline']);

        if ($candidates->isNotEmpty()) {
            $first         = $candidates->first();
            $nextDeadline  = $first['deadline'];
            $daysLeft      = (int) now()->diffInDays($nextDeadline, false);
        }

        // ── Chart 1 : Radar — completion per module ─────────────────────────
        $radarData = $modules->map(function ($m) use ($progress) {
            $p = $progress->get($m->id);
            return [
                'title' => $m->title,
                'rate'  => $p ? (int) round((float) $p->completion_rate) : 0,
            ];
        })->values();

        // ── Chart 2 : Line — quiz score history ────────────────────────────
        $quizHistory = QuizResult::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->orderBy('completed_at')
            ->get(['score', 'passed', 'completed_at'])
            ->map(fn ($r) => [
                'label'  => Carbon::parse($r->completed_at)->translatedFormat('d M'),
                'score'  => (float) $r->score,
                'passed' => (bool) $r->passed,
            ])
            ->values();

        // ── Resource completion per module ─────────────────────────────────
        $resourceTracker = $modules->map(function ($m) use ($user) {
            $totalRes = $m->resources->count();
            $doneRes  = \DB::table('resource_user')
                ->whereIn('resource_id', $m->resources->pluck('id'))
                ->where('user_id', $user->id)
                ->where('completed', true)
                ->count();
            return [
                'module_id' => $m->id,
                'title'     => $m->title,
                'total'     => $totalRes,
                'done'      => $doneRes,
            ];
        })->values();

        $stats = compact('total', 'completed', 'inProgress', 'avgQuizScore', 'daysLeft')
               + ['nextDeadline' => $nextDeadline?->format('d/m/Y')];

        return view('pages.employee.dashboard', compact(
            'modules', 'progress', 'notifications', 'stats',
            'radarData', 'quizHistory', 'resourceTracker'
        ));
    }
}
