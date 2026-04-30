@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Tableau de bord Admin</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Vue d'ensemble de la plateforme ShieldX</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.users.create', ['role' => 'employee']) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>
                Créer un employé
            </a>
            <a href="{{ route('admin.users.create', ['role' => 'manager']) }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-white/5 dark:text-gray-300 transition">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/></svg>
                Créer un manager
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-brand-50 rounded-xl dark:bg-brand-500/10">
                <svg class="text-brand-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-5">
                <span class="text-sm text-gray-500 dark:text-gray-400">Employés actifs</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['totalEmployees'] }}</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-warning-50 rounded-xl dark:bg-warning-500/10">
                <svg class="text-warning-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-5">
                <span class="text-sm text-gray-500 dark:text-gray-400">Modules actifs</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['activeModules'] }}</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-success-50 rounded-xl dark:bg-success-500/10">
                <svg class="text-success-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-5">
                <span class="text-sm text-gray-500 dark:text-gray-400">Taux de complétion</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['completionRate'] }}%</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-error-50 rounded-xl dark:bg-error-500/10">
                <svg class="text-error-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-5">
                <span class="text-sm text-gray-500 dark:text-gray-400">Employés en retard</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['overdueEmployees'] }}</h4>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-success-200 bg-success-50 p-4 dark:border-success-500/20 dark:bg-success-500/10">
            <p class="text-sm text-success-600 dark:text-success-400">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Charts Row 1 : Status donut + monthly line -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Répartition des statuts</h2>
            @php $hasStatusData = array_sum($statusBreakdown) > 0; @endphp
            @if ($hasStatusData)
                <div id="adminStatusChart" style="height:300px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <svg width="48" height="48" fill="none" viewBox="0 0 24 24" class="mb-2"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/></svg>
                    <p class="text-sm">Aucune donnée de progression</p>
                </div>
            @endif
        </div>

        <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Modules complétés — 6 derniers mois</h2>
            <div id="adminMonthlyChart" style="height:300px"></div>
        </div>
    </div>

    <!-- Charts Row 2 : Module bar + top employees -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Taux de complétion par module</h2>
            @if ($moduleCompletion->count() > 0)
                <div id="adminModuleChart" style="height:340px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun module actif.</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Top 5 employés</h2>
            @if ($topEmployees->where('count', '>', 0)->count() > 0)
                <div id="adminTopChart" style="height:340px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun module complété pour le moment.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent users + activity log -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white">Utilisateurs récents</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-brand-500 hover:text-brand-600">Voir tout</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 dark:border-gray-800">
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Créé le</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($recentUsers as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-500 text-white text-xs font-semibold">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800 dark:text-white">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    @if($user->role === 'manager') bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400
                                    @else bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400 @endif">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    {{ $user->is_active ? 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400' }}">
                                    {{ $user->is_active ? 'Actif' : 'Suspendu' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">Aucun utilisateur trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white">Activité récente</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800 max-h-[400px] overflow-y-auto custom-scrollbar">
                @forelse ($activityLogs as $log)
                <div class="px-5 py-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-800 dark:text-white truncate">
                                {{ $log->user?->name ?? 'Système' }} <span class="font-normal text-gray-500">— {{ $log->action }}</span>
                            </p>
                            @if ($log->description)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2">{{ $log->description }}</p>
                            @endif
                        </div>
                        <span class="text-[11px] text-gray-400 flex-shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-gray-400">
                    <p class="text-sm">Aucune activité enregistrée.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Active modules list (kept for context) -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Modules actifs</h2>
        </div>
        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
            @forelse ($activeModList as $module)
            <div class="flex items-start gap-3 p-3 rounded-xl border border-gray-100 dark:border-gray-800">
                <div class="flex items-center justify-center w-9 h-9 rounded-lg
                    {{ $module->type === 'obligatoire' ? 'bg-brand-50 dark:bg-brand-500/10' : 'bg-gray-100 dark:bg-gray-800' }} flex-shrink-0">
                    <svg class="{{ $module->type === 'obligatoire' ? 'text-brand-500' : 'text-gray-500' }}" width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $module->title }}</p>
                    <span class="text-xs {{ $module->type === 'obligatoire' ? 'text-brand-500' : 'text-gray-500' }}">{{ ucfirst($module->type) }}</span>
                </div>
            </div>
            @empty
            <p class="col-span-full text-center text-sm text-gray-400 py-6">Aucun module actif.</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark    = () => document.documentElement.classList.contains('dark');
    const labelCol  = () => isDark() ? '#9ca3af' : '#6b7280';
    const gridCol   = () => isDark() ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

    // ── Status donut ───────────────────────────────────────────────────────
    @if ($hasStatusData ?? false)
    {
        const data    = @json($statusBreakdown);
        const labels  = ['Pas commencé', 'En cours', 'Complété', 'Échec'];
        const series  = [data.not_started, data.in_progress, data.completed, data.failed];
        const total   = series.reduce((a,b)=>a+b, 0);
        new ApexCharts(document.querySelector('#adminStatusChart'), {
            chart:   { type: 'donut', height: 300, fontFamily: 'inherit' },
            series:  series,
            labels:  labels,
            colors:  ['#9ca3af', '#f79009', '#3ea574', '#f04438'],
            legend:  { position: 'bottom', labels: { colors: labelCol() } },
            dataLabels: { enabled: true, formatter: (v) => Math.round(v) + '%' },
            plotOptions: { pie: { donut: { size: '65%', labels: {
                show: true,
                total: { show: true, label: 'Total', color: labelCol(), formatter: () => total }
            } } } },
            tooltip: { y: { formatter: (v) => v + ' (' + (total ? Math.round(v/total*100) : 0) + '%)' } },
            noData:  { text: 'Aucune donnée disponible' }
        }).render();
    }
    @endif

    // ── Monthly line ──────────────────────────────────────────────────────
    {
        const months = @json($monthlyCompletions);
        new ApexCharts(document.querySelector('#adminMonthlyChart'), {
            chart:   { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
            series:  [{ name: 'Complétés', data: months.map(m => m.count) }],
            xaxis:   { categories: months.map(m => m.label), labels: { style: { colors: labelCol() } } },
            yaxis:   { labels: { style: { colors: labelCol() } }, min: 0, forceNiceScale: true },
            colors:  ['#3ea574'],
            stroke:  { curve: 'smooth', width: 3 },
            fill:    { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0 } },
            grid:    { borderColor: gridCol() },
            dataLabels: { enabled: false },
            tooltip: { y: { formatter: (v) => v + ' module(s) complété(s)' } },
            noData:  { text: 'Aucune donnée disponible' }
        }).render();
    }

    // ── Module bar (color-graded) ─────────────────────────────────────────
    @if ($moduleCompletion->count() > 0)
    {
        const data = @json($moduleCompletion);
        const colorOf = r => r >= 70 ? '#3ea574' : r >= 40 ? '#f79009' : '#f04438';
        new ApexCharts(document.querySelector('#adminModuleChart'), {
            chart:    { type: 'bar', height: 340, toolbar: { show: false }, fontFamily: 'inherit' },
            series:   [{ name: 'Taux moyen', data: data.map(d => ({ x: d.title, y: d.rate, fillColor: colorOf(d.rate) })) }],
            xaxis:    { labels: { style: { colors: labelCol() }, rotate: -30 } },
            yaxis:    { max: 100, labels: { style: { colors: labelCol() }, formatter: v => Math.round(v) + '%' } },
            plotOptions: { bar: { borderRadius: 6, columnWidth: '50%' } },
            dataLabels:{ enabled: true, formatter: v => v + '%', style: { colors: ['#fff'], fontWeight: 600 } },
            grid:     { borderColor: gridCol() },
            tooltip:  { y: { formatter: v => v + '%' } }
        }).render();
    }
    @endif

    // ── Top employees bar ─────────────────────────────────────────────────
    @if ($topEmployees->where('count', '>', 0)->count() > 0)
    {
        const data = @json($topEmployees);
        new ApexCharts(document.querySelector('#adminTopChart'), {
            chart:   { type: 'bar', height: 340, toolbar: { show: false }, fontFamily: 'inherit' },
            series:  [{ name: 'Modules complétés', data: data.map(d => d.count) }],
            xaxis:   { categories: data.map(d => d.name), labels: { style: { colors: labelCol() } } },
            yaxis:   { labels: { style: { colors: labelCol() } }, forceNiceScale: true },
            colors:  ['#3ea574'],
            plotOptions: { bar: { horizontal: true, borderRadius: 6, distributed: false } },
            dataLabels: { enabled: true, style: { colors: ['#fff'], fontWeight: 600 } },
            grid:    { borderColor: gridCol() },
            tooltip: { y: { formatter: v => v + ' module(s)' } }
        }).render();
    }
    @endif
});
</script>
@endpush
@endsection
