<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhishingCampaign;
use App\Models\PhishingResult;

class PhishingReportController extends Controller
{
    public function index()
    {
        $campaigns = PhishingCampaign::withCount(['results',
                'results as opened_count'   => fn ($q) => $q->whereNotNull('opened_at'),
                'results as clicked_count'  => fn ($q) => $q->whereNotNull('clicked_at'),
                'results as reported_count' => fn ($q) => $q->whereNotNull('reported_at'),
            ])
            ->with('creator:id,name')
            ->latest('created_at')
            ->get();

        return view('pages.admin.phishing.index', [
            'title'     => 'Campagnes phishing',
            'campaigns' => $campaigns,
        ]);
    }

    public function show(PhishingCampaign $campaign)
    {
        $results = PhishingResult::where('campaign_id', $campaign->id)
            ->with('user:id,name,email,role')
            ->get();

        $total = $results->count();

        $opened    = $results->filter(fn ($r) => $r->opened_at   !== null)->count();
        $clicked   = $results->filter(fn ($r) => $r->clicked_at  !== null)->count();
        $reported  = $results->filter(fn ($r) => $r->reported_at !== null)->count();
        $redirected = $results->filter(fn ($r) => $r->redirected_to_training === true)->count();

        $pct = fn ($n) => $total > 0 ? round(($n / $total) * 100, 1) : 0;

        $kpis = [
            'total'        => $total,
            'open_rate'    => $pct($opened),
            'click_rate'   => $pct($clicked),
            'report_rate'  => $pct($reported),
        ];

        // Funnel data (5 stages, % of total)
        $funnel = [
            ['label' => 'Envoyé',                 'value' => $total,      'pct' => 100],
            ['label' => 'Ouvert',                 'value' => $opened,     'pct' => $pct($opened)],
            ['label' => 'Cliqué',                 'value' => $clicked,    'pct' => $pct($clicked)],
            ['label' => 'Redirigé vers formation', 'value' => $redirected, 'pct' => $pct($redirected)],
            ['label' => 'Signalé',                 'value' => $reported,   'pct' => $pct($reported)],
        ];

        // Risk distribution
        $highRisk    = $results->filter(fn ($r) => $r->clicked_at  !== null && $r->reported_at === null)->count();
        $mediumRisk  = $results->filter(fn ($r) => $r->opened_at   !== null && $r->clicked_at  === null)->count();
        $safe        = $results->filter(fn ($r) => $r->reported_at !== null)->count();
        $noInteract  = $results->filter(fn ($r) => $r->opened_at   === null)->count();

        $risk = [
            'high'   => $highRisk,
            'medium' => $mediumRisk,
            'safe'   => $safe,
            'none'   => $noInteract,
        ];

        // Per-employee table
        $perEmployee = $results->map(function ($r) {
            $hasClicked  = $r->clicked_at  !== null;
            $hasOpened   = $r->opened_at   !== null;
            $hasReported = $r->reported_at !== null;

            if ($hasReported) {
                $level = 'safe';
                $label = 'SÛR';
            } elseif ($hasClicked) {
                $level = 'high';
                $label = 'ÉLEVÉ';
            } elseif ($hasOpened) {
                $level = 'medium';
                $label = 'MOYEN';
            } else {
                $level = 'none';
                $label = 'AUCUN';
            }

            return (object) [
                'user_name'    => $r->user?->name    ?? '—',
                'user_email'   => $r->user?->email   ?? '—',
                'sent'         => $r->email_sent_at !== null,
                'opened'       => $hasOpened,
                'clicked'      => $hasClicked,
                'reported'     => $hasReported,
                'risk_level'   => $level,
                'risk_label'   => $label,
                'risk_order'   => match ($level) { 'high' => 0, 'medium' => 1, 'none' => 2, 'safe' => 3 },
            ];
        })->sortBy('risk_order')->values();

        return view('pages.admin.phishing.report', [
            'title'       => 'Rapport phishing — ' . $campaign->title,
            'campaign'    => $campaign,
            'kpis'        => $kpis,
            'funnel'      => $funnel,
            'risk'        => $risk,
            'perEmployee' => $perEmployee,
        ]);
    }
}
