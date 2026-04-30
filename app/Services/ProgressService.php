<?php

namespace App\Services;

use App\Models\Module;
use App\Models\Progress;
use App\Models\QuizResult;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    public function recalculate(int $userId, int $moduleId): void
    {
        $module = Module::with(['resources', 'quiz'])->findOrFail($moduleId);

        $totalResources = $module->resources->count();
        $resourceIds    = $module->resources->pluck('id');

        $completedResources = $totalResources > 0
            ? DB::table('resource_user')
                ->where('user_id', $userId)
                ->whereIn('resource_id', $resourceIds)
                ->where('completed', true)
                ->count()
            : 0;

        $hasQuiz = $module->quiz !== null;
        $latestResult = $hasQuiz
            ? QuizResult::where('user_id', $userId)
                ->where('quiz_id', $module->quiz->id)
                ->latest('completed_at')
                ->first()
            : null;

        // % per half
        $resourcePct = $totalResources > 0
            ? ($completedResources / $totalResources) * 100
            : 100;

        $quizPct = $hasQuiz
            ? ($latestResult ? (float) $latestResult->score : 0)
            : 100;

        // Weighted combination
        if ($totalResources === 0 && !$hasQuiz) {
            $completionRate = 0;
        } elseif ($totalResources === 0) {
            $completionRate = $quizPct;
        } elseif (!$hasQuiz) {
            $completionRate = $resourcePct;
        } else {
            $completionRate = ($resourcePct * 0.5) + ($quizPct * 0.5);
        }

        $completionRate = min(100, round($completionRate, 2));

        // Status
        if ($completionRate <= 0) {
            $status = 'not_started';
        } elseif ($hasQuiz && $latestResult && !$latestResult->passed) {
            $status = 'failed';
        } elseif ($completionRate >= 100 && (!$hasQuiz || ($latestResult && $latestResult->passed))) {
            $status = 'completed';
        } else {
            $status = 'in_progress';
        }

        $existing = Progress::where('user_id', $userId)->where('module_id', $moduleId)->first();

        Progress::updateOrCreate(
            ['user_id' => $userId, 'module_id' => $moduleId],
            [
                'completion_rate' => $completionRate,
                'status'          => $status,
                'started_at'      => ($completionRate > 0 && !$existing?->started_at) ? now() : ($existing?->started_at),
                'completed_at'    => ($status === 'completed' && !$existing?->completed_at) ? now() : ($status === 'completed' ? $existing?->completed_at : null),
            ]
        );
    }
}
