@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">
                Tableau de bord — {{ auth()->user()->name }}
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Suivi de la progression de votre équipe
                @if ($teams->isNotEmpty())
                    &middot; {{ $teams->pluck('name')->join(', ') }}
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('manager.export.csv') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                CSV
            </a>
            <a href="{{ route('manager.export.pdf') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                PDF
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-brand-50 rounded-xl dark:bg-brand-500/10">
                <svg class="text-brand-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Taille de l'équipe</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $teamSize }}</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-success-50 rounded-xl dark:bg-success-500/10">
                <svg class="text-success-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Complétion équipe</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $teamCompletionRate }}%</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-warning-50 rounded-xl dark:bg-warning-500/10">
                <svg class="text-warning-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.539-1.118l1.519-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Score quiz moyen</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $avgQuizScore }}%</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-error-50 rounded-xl dark:bg-error-500/10">
                <svg class="text-error-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">En retard</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $employeesOverdue }}</h4>
            </div>
        </div>
    </div>

    <!-- Per-employee chart + quiz score line -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Performance par employé</h2>
            @if ($employeeBars->count() > 0)
                <div id="mgrEmployeeChart" style="height:380px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun employé dans votre équipe.</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Score quiz — 30 derniers jours</h2>
            @php $hasQuizData = $quizDaily->whereNotNull('score')->count() > 0; @endphp
            @if ($hasQuizData)
                <div id="mgrQuizChart" style="height:380px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun quiz complété sur la période.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Per-module bar -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Complétion par module (équipe)</h2>
        @if ($moduleTeamCompletion->count() > 0)
            <div id="mgrModuleChart" style="height:340px"></div>
        @else
            <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                <p class="text-sm">Aucun module actif.</p>
            </div>
        @endif
    </div>

    <!-- Overdue table -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Modules en retard</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Employés ayant dépassé l'échéance sans avoir complété le module</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-white/[0.02]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Employé</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Module</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Échéance</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Retard</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($overdueRows as $r)
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-500 text-white text-xs font-semibold">
                                    {{ strtoupper(substr($r->employee_name, 0, 1)) }}
                                </div>
                                <p class="font-medium text-gray-800 dark:text-white">{{ $r->employee_name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-gray-700 dark:text-gray-300">{{ $r->module_title }}</td>
                        <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $r->deadline->format('d/m/Y') }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400">
                                {{ $r->days_overdue }} jour{{ $r->days_overdue > 1 ? 's' : '' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400">Aucun module en retard.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Employees table (kept) -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Progression des employés</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-white/[0.02]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Employé</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Modules assignés</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Complétés</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($employees as $employee)
                    @php
                        $cdone   = $employee->progress->where('status', 'completed')->count();
                        $tot     = $employee->modules->count();
                        $hasIP   = $employee->progress->where('status', 'in_progress')->isNotEmpty();
                        $status  = $hasIP ? 'En cours' : ($cdone === $tot && $tot > 0 ? 'Complété' : 'Pas commencé');
                        $sClass  = $hasIP
                            ? 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400'
                            : ($cdone === $tot && $tot > 0
                                ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400'
                                : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400');
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-500 text-white text-xs font-semibold">
                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800 dark:text-white">{{ $employee->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $employee->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $tot }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-1.5 rounded-full bg-gray-100 dark:bg-gray-800 max-w-[80px]">
                                    <div class="h-1.5 rounded-full bg-success-500" style="width: {{ $tot > 0 ? round(($cdone/$tot)*100) : 0 }}%"></div>
                                </div>
                                <span class="text-gray-700 dark:text-gray-300">{{ $cdone }}/{{ $tot }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sClass }}">{{ $status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400">Aucun employé dans votre équipe.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark   = () => document.documentElement.classList.contains('dark');
    const labelCol = () => isDark() ? '#9ca3af' : '#6b7280';
    const gridCol  = () => isDark() ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

    @if ($employeeBars->count() > 0)
    {
        const data = @json($employeeBars);
        new ApexCharts(document.querySelector('#mgrEmployeeChart'), {
            chart:    { type: 'bar', height: 380, toolbar: { show: false }, fontFamily: 'inherit' },
            series:   [
                { name: 'Complétion (%)',     data: data.map(d => d.rate)   },
                { name: 'Quiz échoués',       data: data.map(d => d.failed) }
            ],
            xaxis:    { categories: data.map(d => d.name), labels: { style: { colors: labelCol() } } },
            yaxis:    { labels: { style: { colors: labelCol() } } },
            colors:   ['#3ea574', '#f04438'],
            plotOptions: { bar: { horizontal: true, borderRadius: 5, barHeight: '70%' } },
            dataLabels: { enabled: false },
            legend:   { labels: { colors: labelCol() } },
            grid:     { borderColor: gridCol() },
            tooltip:  { shared: true, intersect: false }
        }).render();
    }
    @endif

    @if ($hasQuizData ?? false)
    {
        const data = @json($quizDaily);
        new ApexCharts(document.querySelector('#mgrQuizChart'), {
            chart:    { type: 'line', height: 380, toolbar: { show: false }, fontFamily: 'inherit' },
            series:   [{ name: 'Score moyen', data: data.map(d => d.score) }],
            xaxis:    { categories: data.map(d => d.label), labels: { style: { colors: labelCol() }, rotate: -45, hideOverlappingLabels: true } },
            yaxis:    { min: 0, max: 100, labels: { style: { colors: labelCol() }, formatter: v => v === null ? '' : Math.round(v) + '%' } },
            colors:   ['#3ea574'],
            stroke:   { curve: 'smooth', width: 3 },
            markers:  { size: 4, colors: ['#3ea574'], strokeWidth: 0 },
            grid:     { borderColor: gridCol() },
            dataLabels: { enabled: false },
            tooltip:  { y: { formatter: v => v === null ? 'Aucune donnée' : v + '%' } }
        }).render();
    }
    @endif

    @if ($moduleTeamCompletion->count() > 0)
    {
        const data = @json($moduleTeamCompletion);
        const colorOf = r => r >= 70 ? '#3ea574' : r >= 40 ? '#f79009' : '#f04438';
        new ApexCharts(document.querySelector('#mgrModuleChart'), {
            chart:    { type: 'bar', height: 340, toolbar: { show: false }, fontFamily: 'inherit' },
            series:   [{ name: 'Taux moyen', data: data.map(d => ({ x: d.title, y: d.rate, fillColor: colorOf(d.rate) })) }],
            xaxis:    { labels: { style: { colors: labelCol() }, rotate: -30 } },
            yaxis:    { max: 100, labels: { style: { colors: labelCol() }, formatter: v => Math.round(v) + '%' } },
            plotOptions: { bar: { borderRadius: 6, columnWidth: '55%' } },
            dataLabels: { enabled: true, formatter: v => v + '%', style: { colors: ['#fff'], fontWeight: 600 } },
            grid:     { borderColor: gridCol() },
            tooltip:  { y: { formatter: v => v + '%' } }
        }).render();
    }
    @endif
});
</script>
@endpush
@endsection
