<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Progress;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $manager = auth()->user();
        $teams   = $manager->managedTeam;
        $teamIds = $teams->pluck('id');

        $employees = User::whereIn('team_id', $teamIds)
            ->where('role', 'employee')
            ->where('is_active', true)
            ->with(['progress', 'modules'])
            ->get();

        $employeeIds = $employees->pluck('id');

        // ── KPI cards ──────────────────────────────────────────────────────
        $teamSize = $employees->count();

        $teamCompletionRate = $teamSize > 0
            ? round((float) Progress::whereIn('user_id', $employeeIds)->avg('completion_rate'))
            : 0;

        $avgQuizScore = $teamSize > 0
            ? round((float) QuizResult::whereIn('user_id', $employeeIds)->avg('score'))
            : 0;

        $employeesOverdue = User::whereIn('id', $employeeIds)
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

        // ── Legacy KPIs (kept so blade still renders) ──────────────────────
        $completedAll = 0;
        $inProgress   = 0;
        $notStarted   = 0;
        foreach ($employees as $emp) {
            $hasIP = $emp->progress->where('status', 'in_progress')->isNotEmpty();
            $hasC  = $emp->progress->where('status', 'completed')->isNotEmpty();
            if ($hasIP)                                                                      $inProgress++;
            elseif ($hasC && $emp->progress->whereNotIn('status', ['completed'])->isEmpty()) $completedAll++;
            else                                                                              $notStarted++;
        }
        $completionRate = $teamCompletionRate; // alias

        // ── Chart 1 : per-employee horizontal bar ───────────────────────────
        $employeeBars = $employees->map(function ($emp) {
            $avg = (float) Progress::where('user_id', $emp->id)->avg('completion_rate');
            $failed = QuizResult::where('user_id', $emp->id)
                ->where('passed', false)
                ->count();
            return [
                'name'      => $emp->name,
                'rate'      => round($avg),
                'failed'    => $failed,
            ];
        })->sortByDesc('rate')->values();

        // ── Chart 2 : avg quiz score per day, last 30 days ──────────────────
        $quizDailyRaw = QuizResult::whereIn('user_id', $employeeIds)
            ->where('completed_at', '>=', now()->subDays(29)->startOfDay())
            ->selectRaw('DATE(completed_at) as d, AVG(score) as avg_score')
            ->groupBy('d')
            ->pluck('avg_score', 'd');

        $quizDaily = collect(range(29, 0))->map(function ($i) use ($quizDailyRaw) {
            $date = now()->subDays($i)->format('Y-m-d');
            $score = $quizDailyRaw[$date] ?? null;
            return [
                'label' => now()->subDays($i)->format('d/m'),
                'score' => $score !== null ? round((float) $score, 1) : null,
            ];
        });

        // ── Chart 3 : per-module completion of the team ─────────────────────
        $modules = Module::where('is_active', true)
            ->withCount([
                'progress as total_assigned'  => fn ($q) => $q->whereIn('user_id', $employeeIds),
                'progress as total_completed' => fn ($q) => $q->where('status', 'completed')->whereIn('user_id', $employeeIds),
            ])
            ->withAvg(
                ['progress as team_avg' => fn ($q) => $q->whereIn('user_id', $employeeIds)],
                'completion_rate'
            )
            ->orderBy('order')
            ->get();

        $moduleTeamCompletion = $modules->map(fn ($m) => [
            'title' => $m->title,
            'rate'  => round((float) ($m->team_avg ?? 0)),
        ])->values();

        // ── Overdue table ───────────────────────────────────────────────────
        $overdueRows = DB::table('module_user')
            ->join('modules', 'modules.id', '=', 'module_user.module_id')
            ->join('users',   'users.id',   '=', 'module_user.user_id')
            ->leftJoin('progress', function ($j) {
                $j->on('progress.user_id',   '=', 'module_user.user_id')
                  ->on('progress.module_id', '=', 'module_user.module_id');
            })
            ->whereIn('module_user.user_id', $employeeIds)
            ->where(function ($q) {
                $q->where('module_user.due_date', '<', now())
                  ->orWhere(function ($q2) {
                      $q2->whereNull('module_user.due_date')
                         ->where('modules.deadline', '<', now());
                  });
            })
            ->where(function ($q) {
                $q->whereNull('progress.status')
                  ->orWhere('progress.status', '!=', 'completed');
            })
            ->select([
                'users.name as employee_name',
                'modules.title as module_title',
                DB::raw('COALESCE(module_user.due_date, modules.deadline) as effective_deadline'),
            ])
            ->orderBy('effective_deadline', 'asc')
            ->get()
            ->map(function ($r) {
                $deadline = \Carbon\Carbon::parse($r->effective_deadline);
                return (object) [
                    'employee_name' => $r->employee_name,
                    'module_title'  => $r->module_title,
                    'deadline'      => $deadline,
                    'days_overdue'  => $deadline->diffInDays(now()),
                ];
            });

        $totalEmployees = $teamSize;

        return view('pages.manager.dashboard', compact(
            'teams', 'employees', 'modules',
            'teamSize', 'teamCompletionRate', 'avgQuizScore', 'employeesOverdue',
            'totalEmployees', 'completedAll', 'inProgress', 'notStarted', 'completionRate',
            'employeeBars', 'quizDaily', 'moduleTeamCompletion', 'overdueRows'
        ));
    }
}
