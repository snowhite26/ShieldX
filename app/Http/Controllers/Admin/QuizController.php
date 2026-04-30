<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Answer;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function store(Request $request, Module $module)
    {
        if ($module->quiz) {
            return back()->with('error', 'Ce module possède déjà un quiz.');
        }

        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'pass_score'        => 'required|integer|min:1|max:100',
            'max_attempts'      => 'required|integer|min:1|max:10',
            'time_limit'        => 'nullable|integer|min:1',
            'shuffle_questions' => 'boolean',
        ]);

        $data['module_id']        = $module->id;
        $data['shuffle_questions'] = $request->boolean('shuffle_questions', true);

        $quiz = Quiz::create($data);

        ActivityLog::log('quiz_created', "Quiz créé pour le module : {$module->title}", ['quiz_id' => $quiz->id]);

        return back()->with('success', 'Quiz créé. Ajoutez maintenant des questions.');
    }

    public function update(Request $request, Module $module, Quiz $quiz)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'pass_score'        => 'required|integer|min:1|max:100',
            'max_attempts'      => 'required|integer|min:1|max:10',
            'time_limit'        => 'nullable|integer|min:1',
            'shuffle_questions' => 'boolean',
        ]);

        $data['shuffle_questions'] = $request->boolean('shuffle_questions');
        $quiz->update($data);

        return back()->with('success', 'Quiz mis à jour.');
    }

    public function destroy(Module $module, Quiz $quiz)
    {
        $quiz->delete();
        ActivityLog::log('quiz_deleted', "Quiz supprimé pour le module : {$module->title}");
        return back()->with('success', 'Quiz supprimé.');
    }

    // ── Questions ───────────────────────────────────────────────────────────

    public function storeQuestion(Request $request, Module $module, Quiz $quiz)
    {
        $data = $request->validate([
            'text'        => 'required|string',
            'type'        => 'required|in:qcm,vrai_faux,reponse_unique',
            'explanation' => 'nullable|string',
            'answers'     => 'required|array|min:2',
            'answers.*.text'       => 'required|string',
            'answers.*.is_correct' => 'boolean',
        ]);

        $question = $quiz->questions()->create([
            'text'        => $data['text'],
            'type'        => $data['type'],
            'explanation' => $data['explanation'] ?? null,
            'order'       => $quiz->questions()->max('order') + 1,
        ]);

        foreach ($data['answers'] as $i => $ans) {
            $question->answers()->create([
                'text'       => $ans['text'],
                'is_correct' => !empty($ans['is_correct']),
                'order'      => $i,
            ]);
        }

        return back()->with('success', 'Question ajoutée.');
    }

    public function updateQuestion(Request $request, Module $module, Quiz $quiz, Question $question)
    {
        $data = $request->validate([
            'text'        => 'required|string',
            'type'        => 'required|in:qcm,vrai_faux,reponse_unique',
            'explanation' => 'nullable|string',
            'answers'     => 'required|array|min:2',
            'answers.*.text'       => 'required|string',
            'answers.*.is_correct' => 'boolean',
        ]);

        $question->update([
            'text'        => $data['text'],
            'type'        => $data['type'],
            'explanation' => $data['explanation'] ?? null,
        ]);

        $question->answers()->delete();
        foreach ($data['answers'] as $i => $ans) {
            $question->answers()->create([
                'text'       => $ans['text'],
                'is_correct' => !empty($ans['is_correct']),
                'order'      => $i,
            ]);
        }

        return back()->with('success', 'Question mise à jour.');
    }

    public function destroyQuestion(Module $module, Quiz $quiz, Question $question)
    {
        $question->delete();
        return back()->with('success', 'Question supprimée.');
    }
}
