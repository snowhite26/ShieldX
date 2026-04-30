@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner -->
    <div class="rounded-2xl border border-brand-100 bg-gradient-to-r from-brand-500 to-brand-600 p-6 dark:border-brand-800">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-white">Bonjour, {{ auth()->user()->name }} 👋</h1>
                <p class="text-brand-100 text-sm mt-1">Votre progression en cybersécurité</p>
            </div>
            <div class="hidden sm:flex items-center justify-center w-14 h-14 rounded-2xl bg-white/20">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L3 7v5c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7L12 2z" fill="white"/>
                </svg>
            </div>
        </div>

        @if ($stats['total'] > 0)
        <div class="mt-5">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm text-white/80">Progression globale</span>
                <span class="text-sm font-semibold text-white">{{ round(($stats['completed'] / max(1, $stats['total'])) * 100) }}%</span>
            </div>
            <div class="h-2.5 rounded-full bg-white/20">
                <div class="h-2.5 rounded-full bg-white transition-all"
                    style="width: {{ round(($stats['completed'] / max(1, $stats['total'])) * 100) }}%"></div>
            </div>
        </div>
        @endif
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <span class="text-sm text-gray-500 dark:text-gray-400">Modules assignés</span>
            <h4 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">{{ $stats['total'] }}</h4>
        </div>

        <div class="rounded-2xl border border-success-100 bg-success-50 p-5 dark:border-success-500/20 dark:bg-success-500/5">
            <span class="text-sm text-success-600 dark:text-success-400">Complétés</span>
            <h4 class="mt-2 text-3xl font-bold text-success-700 dark:text-success-300">{{ $stats['completed'] }}</h4>
        </div>

        <div class="rounded-2xl border border-warning-100 bg-warning-50 p-5 dark:border-warning-500/20 dark:bg-warning-500/5">
            <span class="text-sm text-warning-600 dark:text-warning-400">Score quiz moyen</span>
            <h4 class="mt-2 text-3xl font-bold text-warning-700 dark:text-warning-300">{{ $stats['avgQuizScore'] }}%</h4>
        </div>

        <div class="rounded-2xl border border-error-100 bg-error-50 p-5 dark:border-error-500/20 dark:bg-error-500/5">
            <span class="text-sm text-error-600 dark:text-error-400">Prochaine échéance</span>
            @if (!is_null($stats['daysLeft']))
                <h4 class="mt-2 text-3xl font-bold text-error-700 dark:text-error-300">
                    {{ $stats['daysLeft'] }}<span class="text-base font-medium ml-1">jour{{ $stats['daysLeft'] > 1 ? 's' : '' }}</span>
                </h4>
                <p class="text-xs text-error-600/80 mt-1">{{ $stats['nextDeadline'] }}</p>
            @else
                <h4 class="mt-2 text-3xl font-bold text-error-700 dark:text-error-300">—</h4>
                <p class="text-xs text-error-600/80 mt-1">Aucune échéance à venir</p>
            @endif
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Couverture par module</h2>
            @if ($radarData->count() > 0)
                <div id="empRadarChart" style="height:500px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun module assigné.</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Historique des quiz</h2>
            @if ($quizHistory->count() > 0)
                <div id="empQuizChart" style="height:500px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun quiz complété pour le moment.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Per-module progress bars + resource tracker -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Mes modules</h2>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @forelse ($modules as $module)
            @php
                $p          = $progress->get($module->id);
                $status     = $p->status ?? 'not_started';
                $rate       = (int) round((float) ($p->completion_rate ?? 0));
                $resInfo    = $resourceTracker->firstWhere('module_id', $module->id);
                $resTotal   = $resInfo['total'] ?? 0;
                $resDone    = $resInfo['done']  ?? 0;
                $statusMap  = [
                    'not_started' => ['lbl' => 'À faire',  'cls' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',                  'bar' => 'bg-gray-400'],
                    'in_progress' => ['lbl' => 'En cours', 'cls' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400',     'bar' => 'bg-warning-500'],
                    'completed'   => ['lbl' => 'Complété', 'cls' => 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400',     'bar' => 'bg-success-500'],
                    'failed'      => ['lbl' => 'Échec',    'cls' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',             'bar' => 'bg-error-500'],
                ];
                $sm = $statusMap[$status] ?? $statusMap['not_started'];
            @endphp
            <div class="px-6 py-4">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $module->title }}</p>
                        <div class="flex items-center gap-2 mt-1 text-xs text-gray-500 dark:text-gray-400">
                            <span>{{ $resDone }}/{{ $resTotal }} ressource{{ $resTotal > 1 ? 's' : '' }}</span>
                            @if ($module->type === 'obligatoire')
                                <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                                <span class="text-brand-500">Obligatoire</span>
                            @endif
                        </div>
                    </div>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium flex-shrink-0 {{ $sm['cls'] }}">
                        {{ $sm['lbl'] }}
                    </span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex-1 h-2 rounded-full bg-gray-100 dark:bg-gray-800">
                        <div class="h-2 rounded-full transition-all {{ $sm['bar'] }}" style="width: {{ $rate }}%"></div>
                    </div>
                    <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 w-10 text-right">{{ $rate }}%</span>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-gray-400">
                <p class="text-sm">Aucun module assigné pour le moment.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Notifications panel (kept) -->
    @if ($notifications->count() > 0)
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Notifications non lues</h2>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach ($notifications as $notif)
            @php
                $iconClass = match($notif->type ?? 'info') {
                    'reminder' => 'bg-warning-50 text-warning-500 dark:bg-warning-500/10',
                    'success'  => 'bg-success-50 text-success-500 dark:bg-success-500/10',
                    'error'    => 'bg-error-50 text-error-500 dark:bg-error-500/10',
                    default    => 'bg-brand-50 text-brand-500 dark:bg-brand-500/10',
                };
            @endphp
            <div class="flex items-start gap-3 px-6 py-4 hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full {{ $iconClass }}">
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $notif->title }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark   = () => document.documentElement.classList.contains('dark');
    const labelCol = () => isDark() ? '#9ca3af' : '#6b7280';
    const gridCol  = () => isDark() ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

    @if ($radarData->count() > 0)
    {
        const data = @json($radarData);
        new ApexCharts(document.querySelector('#empRadarChart'), {
            chart:   { type: 'radar', height: 500, toolbar: { show: false }, fontFamily: 'inherit' },
            series:  [{ name: 'Complétion', data: data.map(d => d.rate) }],
            xaxis:   { categories: data.map(d => d.title), labels: { style: { colors: labelCol(), fontSize: '11px' } } },
            yaxis:   { max: 100, tickAmount: 4, labels: { style: { colors: labelCol() }, formatter: v => Math.round(v) + '%' } },
            colors:  ['#3ea574'],
            fill:    { opacity: 0.25 },
            stroke:  { width: 2 },
            markers: { size: 4 },
            grid:    { borderColor: gridCol() },
            tooltip: { y: { formatter: v => v + '%' } }
        }).render();
    }
    @endif

    @if ($quizHistory->count() > 0)
    {
        const data       = @json($quizHistory);
        const pointColor = data.map(d => d.passed ? '#3ea574' : '#f04438');
        new ApexCharts(document.querySelector('#empQuizChart'), {
            chart:   { type: 'line', height: 500, toolbar: { show: false }, fontFamily: 'inherit' },
            series:  [{ name: 'Score', data: data.map(d => d.score) }],
            xaxis:   { categories: data.map(d => d.label), labels: { style: { colors: labelCol() } } },
            yaxis:   { min: 0, max: 100, labels: { style: { colors: labelCol() }, formatter: v => Math.round(v) + '%' } },
            stroke:  { curve: 'smooth', width: 3, colors: ['#3ea574'] },
            markers: { size: 6, colors: pointColor, strokeWidth: 0 },
            colors:  ['#3ea574'],
            grid:    { borderColor: gridCol() },
            dataLabels: { enabled: false },
            tooltip: {
                custom: ({ series, seriesIndex, dataPointIndex }) => {
                    const item = data[dataPointIndex];
                    const badge = item.passed
                        ? '<span style="color:#3ea574;font-weight:600">Réussi</span>'
                        : '<span style="color:#f04438;font-weight:600">Échec</span>';
                    return '<div style="padding:8px 12px"><div style="font-size:11px;color:#999">' + item.label + '</div><div style="font-size:14px;font-weight:600">' + item.score + '% — ' + badge + '</div></div>';
                }
            }
        }).render();
    }
    @endif
});
</script>
@endpush
@endsection
