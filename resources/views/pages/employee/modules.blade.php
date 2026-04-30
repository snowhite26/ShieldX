@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div>
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">Mes modules de formation</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $modules->count() }} module(s) assigné(s)</p>
    </div>

    <!-- Modules Grid -->
    @if ($modules->isEmpty())
    <div class="rounded-2xl border border-gray-200 bg-white p-12 text-center dark:border-gray-800 dark:bg-white/[0.03]">
        <svg class="mx-auto mb-4 text-gray-300" width="48" height="48" fill="none" viewBox="0 0 24 24">
            <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <p class="text-gray-500 dark:text-gray-400">Aucun module ne vous a encore été assigné.</p>
    </div>
    @else
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach ($modules as $module)
        @php
            $prog   = $progress->get($module->id);
            $status = $prog->status ?? 'not_started';
            $rate   = $prog->completion_rate ?? 0;

            $isLate = $module->type === 'obligatoire'
                && $module->deadline
                && now()->isAfter($module->deadline)
                && $status !== 'completed';

            if ($isLate) $status = 'late';

            $statusConfig = [
                'not_started' => ['label' => 'À faire',      'class' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',           'bar' => 'bg-gray-400'],
                'in_progress' => ['label' => 'En cours',     'class' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-400', 'bar' => 'bg-warning-500'],
                'completed'   => ['label' => 'Complété',     'class' => 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-400', 'bar' => 'bg-success-500'],
                'failed'      => ['label' => 'Échec',        'class' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',         'bar' => 'bg-error-500'],
                'late'        => ['label' => 'En retard',    'class' => 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400',         'bar' => 'bg-error-500'],
            ];
            $sc = $statusConfig[$status] ?? $statusConfig['not_started'];

            $resourceCount = $module->resources->count();
        @endphp

        <div class="flex flex-col rounded-2xl border bg-white dark:bg-white/[0.03] overflow-hidden
            {{ $isLate ? 'border-error-200 dark:border-error-500/20' : 'border-gray-200 dark:border-gray-800' }}">

            <!-- Card Header -->
            <div class="p-5 flex-1">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl flex-shrink-0
                        {{ $module->type === 'obligatoire' ? 'bg-brand-50 dark:bg-brand-500/10' : 'bg-gray-100 dark:bg-gray-800' }}">
                        <svg class="{{ $module->type === 'obligatoire' ? 'text-brand-500' : 'text-gray-500' }}" width="20" height="20" fill="none" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sc['class'] }}">
                        {{ $sc['label'] }}
                    </span>
                </div>

                <h3 class="text-sm font-semibold text-gray-800 dark:text-white mb-1">{{ $module->title }}</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2 mb-3">{{ $module->description }}</p>

                <!-- Meta -->
                <div class="flex flex-wrap gap-3 text-xs text-gray-500 dark:text-gray-400 mb-4">
                    <span class="flex items-center gap-1">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24">
                            <path d="M7 21h10M12 21V3m0 0l-4 4m4-4l4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        {{ $resourceCount }} ressource{{ $resourceCount > 1 ? 's' : '' }}
                    </span>
                    @if ($module->type === 'obligatoire')
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                            Obligatoire
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                            Optionnel
                        </span>
                    @endif
                    @if ($module->deadline)
                        <span class="flex items-center gap-1 {{ $isLate ? 'text-error-500 font-medium' : '' }}">
                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24">
                                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            {{ \Carbon\Carbon::parse($module->deadline)->format('d/m/Y') }}
                        </span>
                    @endif
                </div>

                <!-- Progress Bar -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Progression</span>
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ $rate }}%</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                        <div class="h-2 rounded-full transition-all {{ $sc['bar'] }}" style="width: {{ $rate }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Card Footer -->
            <div class="px-5 pb-5">
                @if ($status === 'completed')
                    <a href="{{ route('employee.modules.show', $module) }}"
                        class="block w-full text-center rounded-lg border border-success-200 bg-success-50 px-4 py-2.5 text-sm font-medium text-success-600 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-400">
                        ✓ Module complété
                    </a>
                @else
                    <a href="{{ route('employee.modules.show', $module) }}"
                        class="block w-full text-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                        {{ $status === 'in_progress' ? 'Continuer' : 'Commencer' }}
                    </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
