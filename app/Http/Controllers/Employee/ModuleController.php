<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Progress;
use App\Models\QuizResult;
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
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

        return view('pages.employee.modules', compact('modules', 'progress'));
    }

    public function show(Module $module)
    {
        $user = auth()->user();

        if (!$user->modules()->where('module_id', $module->id)->exists()) {
            abort(403, 'Ce module ne vous est pas assigné.');
        }

        $module->load(['resources', 'quiz.questions.answers']);

        $progress = Progress::where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->first();

        // Which resources has the user completed?
        $completedResourceIds = DB::table('resource_user')
            ->where('user_id', $user->id)
            ->whereIn('resource_id', $module->resources->pluck('id'))
            ->where('completed', true)
            ->pluck('resource_id')
            ->toArray();

        $latestQuizResult = $module->quiz
            ? QuizResult::where('user_id', $user->id)
                ->where('quiz_id', $module->quiz->id)
                ->latest('completed_at')
                ->first()
            : null;

        $attemptCount = $module->quiz
            ? QuizResult::where('user_id', $user->id)
                ->where('quiz_id', $module->quiz->id)
                ->count()
            : 0;

        return view('pages.employee.module-show', compact(
            'module', 'progress', 'completedResourceIds', 'latestQuizResult', 'attemptCount'
        ));
    }
}
