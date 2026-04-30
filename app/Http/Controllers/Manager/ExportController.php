<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Progress;
use App\Models\QuizResult;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    private function getTeamData(): array
    {
        $manager   = auth()->user();
        $teams     = $manager->managedTeam;
        $teamIds   = $teams->pluck('id');

        $employees = User::whereIn('team_id', $teamIds)
            ->where('role', 'employee')
            ->where('is_active', true)
            ->get();

        $employeeIds = $employees->pluck('id');

        $rows = $employees->map(function ($emp) {
            $avgRate = (float) Progress::where('user_id', $emp->id)->avg('completion_rate');
            $avgScore = (float) QuizResult::where('user_id', $emp->id)->avg('score');
            $failed   = QuizResult::where('user_id', $emp->id)->where('passed', false)->count();

            return [
                'name'       => $emp->name,
                'email'      => $emp->email,
                'team'       => $emp->team?->name ?? '—',
                'completion' => round($avgRate),
                'quiz_score' => round($avgScore),
                'quiz_failed' => $failed,
            ];
        });

        return [
            'manager'   => $manager,
            'teams'     => $teams,
            'employees' => $rows,
            'generated' => now()->format('d/m/Y H:i'),
        ];
    }

    public function downloadCsv()
    {
        $data = $this->getTeamData();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rapport-equipe-' . now()->format('Ymd') . '.csv"',
        ];

        $callback = function () use ($data) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            fputcsv($handle, ['Nom', 'Email', 'Équipe', 'Complétion (%)', 'Score quiz moyen (%)', 'Quiz échoués'], ';');

            foreach ($data['employees'] as $row) {
                fputcsv($handle, [
                    $row['name'],
                    $row['email'],
                    $row['team'],
                    $row['completion'],
                    $row['quiz_score'],
                    $row['quiz_failed'],
                ], ';');
            }

            fclose($handle);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function downloadPdf()
    {
        $data = $this->getTeamData();

        $pdf = Pdf::loadView('exports.manager-report', $data)->setPaper('a4', 'landscape');

        return $pdf->download('rapport-equipe-' . now()->format('Ymd') . '.pdf');
    }
}
