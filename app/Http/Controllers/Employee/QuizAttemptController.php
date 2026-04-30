<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Services\ProgressService;
use Illuminate\Http\Request;

class QuizAttemptController extends Controller
{
    public function __construct(private ProgressService $progressService) {}

    public function show(Module $module)
    {
        $user = auth()->user();

        if (!$user->modules()->where('module_id', $module->id)->exists()) {
            abort(403);
        }

        $quiz = $module->quiz;
        if (!$quiz) {
            return back()->with('error', 'Ce module ne possède pas de quiz.');
        }

        // Check attempt limit
        $attemptCount = QuizResult::where('user_id', $user->id)->where('quiz_id', $quiz->id)->count();
        if ($attemptCount >= $quiz->max_attempts) {
            $latest = QuizResult::where('user_id', $user->id)->where('quiz_id', $quiz->id)->latest('completed_at')->first();
            return view('pages.employee.quiz.result', compact('module', 'quiz', 'latest'))->with('limitReached', true);
        }

        $questions = $quiz->questions()->with('answers')->get();
        if ($quiz->shuffle_questions) {
            $questions = $questions->shuffle();
        }

        return view('pages.employee.quiz.show', compact('module', 'quiz', 'questions', 'attemptCount'));
    }

    public function store(Request $request, Module $module)
    {
        $user = auth()->user();

        if (!$user->modules()->where('module_id', $module->id)->exists()) {
            abort(403);
        }

        $quiz = $module->quiz;
        if (!$quiz) {
            abort(404);
        }

        $attemptCount = QuizResult::where('user_id', $user->id)->where('quiz_id', $quiz->id)->count();
        if ($attemptCount >= $quiz->max_attempts) {
            return back()->with('error', 'Nombre maximum de tentatives atteint.');
        }

        $questions    = $quiz->questions()->with('answers')->get();
        $answers      = $request->input('answers', []);
        $totalQ       = $questions->count();
        $correctCount = 0;
        $answersData  = [];

        foreach ($questions as $q) {
            $userAnswerIds = (array) ($answers[$q->id] ?? []);
            $correctIds    = $q->answers->where('is_correct', true)->pluck('id')->toArray();

            sort($userAnswerIds);
            sort($correctIds);

            $isCorrect = ($userAnswerIds == $correctIds);
            if ($isCorrect) $correctCount++;

            $answersData[] = [
                'question_id'   => $q->id,
                'question_text' => $q->text,
                'user_answers'  => $userAnswerIds,
                'correct_answers' => $correctIds,
                'is_correct'    => $isCorrect,
                'explanation'   => $q->explanation,
            ];
        }

        $score  = $totalQ > 0 ? round(($correctCount / $totalQ) * 100, 2) : 0;
        $passed = $score >= $quiz->pass_score;

        $result = QuizResult::create([
            'user_id'        => $user->id,
            'quiz_id'        => $quiz->id,
            'score'          => $score,
            'passed'         => $passed,
            'attempt_number' => $attemptCount + 1,
            'answers_data'   => $answersData,
            'started_at'     => $request->input('started_at') ? \Carbon\Carbon::parse($request->input('started_at')) : now(),
            'completed_at'   => now(),
        ]);

        // Recalculate progress
        $this->progressService->recalculate($user->id, $module->id);

        ActivityLog::log(
            $passed ? 'quiz_passed' : 'quiz_failed',
            "Quiz \"{$quiz->title}\" — score : {$score}% — " . ($passed ? 'Réussi' : 'Échoué'),
            ['quiz_id' => $quiz->id, 'module_id' => $module->id, 'score' => $score]
        );

        return redirect()->route('employee.modules.quiz.result', [$module, 'result' => $result->id]);
    }

    public function result(Module $module, Request $request)
    {
        $user   = auth()->user();
        $quiz   = $module->quiz;
        $latest = QuizResult::where('user_id', $user->id)
            ->where('quiz_id', $quiz->id)
            ->find($request->result)
            ?? QuizResult::where('user_id', $user->id)->where('quiz_id', $quiz->id)->latest('completed_at')->firstOrFail();

        return view('pages.employee.quiz.result', compact('module', 'quiz', 'latest'));
    }
}
