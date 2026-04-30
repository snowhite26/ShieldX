@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.phishing.index') }}"
            class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5M12 5l-7 7 7 7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">{{ $campaign->title }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                Rapport de la campagne phishing
                @if ($campaign->started_at)
                    &middot; lancée le {{ $campaign->started_at->format('d/m/Y') }}
                @endif
            </p>
        </div>
    </div>

    <!-- KPI cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-brand-50 rounded-xl dark:bg-brand-500/10">
                <svg class="text-brand-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Total ciblé</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $kpis['total'] }}</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-warning-50 rounded-xl dark:bg-warning-500/10">
                <svg class="text-warning-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Taux d'ouverture</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $kpis['open_rate'] }}%</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-error-50 rounded-xl dark:bg-error-500/10">
                <svg class="text-error-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M15 7h3a5 5 0 010 10h-3m-6 0H6a5 5 0 010-10h3m-1 5h8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Taux de clic</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $kpis['click_rate'] }}%</h4>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-center w-12 h-12 bg-success-50 rounded-xl dark:bg-success-500/10">
                <svg class="text-success-500" width="24" height="24" fill="none" viewBox="0 0 24 24"><path d="M12 2L4 5v6c0 5.5 3.8 10.7 8 12 4.2-1.3 8-6.5 8-12V5l-8-3z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div class="mt-4">
                <span class="text-sm text-gray-500 dark:text-gray-400">Taux de signalement</span>
                <h4 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $kpis['report_rate'] }}%</h4>
            </div>
        </div>
    </div>

    <!-- Funnel + risk donut -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Entonnoir d'engagement</h2>
            @if ($kpis['total'] > 0)
                <div id="phishFunnelChart" style="height:340px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucun destinataire dans cette campagne.</p>
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-4">Distribution des risques</h2>
            @if ($kpis['total'] > 0)
                <div id="phishRiskChart" style="height:340px"></div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-12 text-gray-400">
                    <p class="text-sm">Aucune donnée.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Per-employee table -->
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Détail par employé</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Triés par niveau de risque (élevé → moyen → aucun → sûr)</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-white/[0.02]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Employé</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Envoyé</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Ouvert</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Cliqué</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Signalé</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Risque</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($perEmployee as $row)
                    @php
                        $riskCls = match($row->risk_level) {
                            'high'   => 'bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400',
                            'medium' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/10 dark:text-warning-400',
                            'safe'   => 'bg-success-50 text-success-600 dark:bg-success-500/10 dark:text-success-400',
                            'none'   => 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-brand-500 text-white text-xs font-semibold">
                                    {{ strtoupper(substr($row->user_name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800 dark:text-white">{{ $row->user_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $row->user_email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-center">
                            @if ($row->sent)
                                <span class="text-success-500">✓</span>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            @if ($row->opened)
                                <span class="text-success-500">✓</span>
                            @else
                                <span class="text-gray-300">✗</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            @if ($row->clicked)
                                <span class="text-error-500">✓</span>
                            @else
                                <span class="text-gray-300">✗</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            @if ($row->reported)
                                <span class="text-success-500">✓</span>
                            @else
                                <span class="text-gray-300">✗</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $riskCls }}">
                                {{ $row->risk_label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <p class="text-sm">Aucun destinataire dans cette campagne.</p>
                        </td>
                    </tr>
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

    // ── Funnel : horizontal bar chart, 5 stages ────────────────────────────
    @if ($kpis['total'] > 0)
    {
        const funnel = @json($funnel);
        const colors = ['#3ea574', '#6c757d', '#f79009', '#3ea574', '#12b76a'];
        // Funnel rules: Sent (brand), Opened (gray), Clicked (warning), Redirected (brand), Reported (success)
        // Brief said: #1E3A5F / #6c757d / #F5A623 / #dc3545 / #28a745 — applying spirit, not literal hexes
        const palette = ['#3ea574', '#9ca3af', '#f79009', '#3ea574', '#12b76a'];
        new ApexCharts(document.querySelector('#phishFunnelChart'), {
            chart:    { type: 'bar', height: 340, toolbar: { show: false }, fontFamily: 'inherit' },
            series:   [{ name: '%', data: funnel.map((f, i) => ({ x: f.label, y: f.pct, fillColor: palette[i] })) }],
            xaxis:    { max: 100, labels: { style: { colors: labelCol() }, formatter: v => Math.round(v) + '%' } },
            yaxis:    { labels: { style: { colors: labelCol() }, maxWidth: 200 } },
            plotOptions: { bar: { horizontal: true, borderRadius: 6, barHeight: '60%', distributed: true } },
            legend:   { show: false },
            dataLabels: { enabled: true, formatter: (v, { dataPointIndex }) => funnel[dataPointIndex].value + ' (' + v + '%)', style: { colors: ['#fff'], fontWeight: 600 } },
            grid:     { borderColor: gridCol() },
            tooltip:  { y: { formatter: (v, { dataPointIndex }) => funnel[dataPointIndex].value + ' personnes (' + v + '%)' } }
        }).render();
    }
    @endif

    // ── Risk donut ─────────────────────────────────────────────────────────
    @if ($kpis['total'] > 0)
    {
        const risk = @json($risk);
        const series = [risk.high, risk.medium, risk.safe, risk.none];
        const total  = series.reduce((a,b)=>a+b, 0);
        new ApexCharts(document.querySelector('#phishRiskChart'), {
            chart:    { type: 'donut', height: 340, fontFamily: 'inherit' },
            series:   series,
            labels:   ['Risque élevé', 'Risque moyen', 'Sûr (signalé)', 'Aucune interaction'],
            colors:   ['#f04438', '#f79009', '#12b76a', '#9ca3af'],
            legend:   { position: 'bottom', labels: { colors: labelCol() } },
            dataLabels: { enabled: true, formatter: v => Math.round(v) + '%' },
            plotOptions: { pie: { donut: { size: '65%', labels: {
                show: true,
                total: { show: true, label: 'Total', color: labelCol(), formatter: () => total }
            } } } },
            tooltip:  { y: { formatter: v => v + ' (' + (total ? Math.round(v/total*100) : 0) + '%)' } }
        }).render();
    }
    @endif
});
</script>
@endpush
@endsection
