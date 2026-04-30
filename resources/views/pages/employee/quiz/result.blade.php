@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('employee.modules.show', $module) }}"
            class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5M12 5l-7 7 7 7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">Résultats — {{ $quiz->title }}</h1>
    </div>

    <!-- Score card -->
    <div class="rounded-2xl border p-8 text-center
        {{ $latest->passed
            ? 'border-success-200 bg-success-50 dark:border-success-500/20 dark:bg-success-500/5'
            : 'border-error-200 bg-error-50 dark:border-error-500/20 dark:bg-error-500/5' }}">
        <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full mb-4
            {{ $latest->passed ? 'bg-success-100 dark:bg-success-500/20' : 'bg-error-100 dark:bg-error-500/20' }}">
            @if ($latest->passed)
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="#12b76a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            @else
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke="#f04438" stroke-width="2.5" stroke-linecap="round"/></svg>
            @endif
        </div>
        <p class="text-4xl font-bold {{ $latest->passed ? 'text-success-700 dark:text-success-400' : 'text-error-700 dark:text-error-400' }}">
            {{ round($latest->score) }}%
        </p>
        <p class="mt-2 text-sm font-medium {{ $latest->passed ? 'text-success-600 dark:text-success-400' : 'text-error-600 dark:text-error-400' }}">
            {{ $latest->passed ? '✓ Réussi' : '✗ Non réussi' }}
        </p>
        <p class="mt-1 text-xs text-gray-500">Seuil de réussite : {{ $quiz->pass_score }}% · Tentative n°{{ $latest->attempt_number }}</p>
    </div>

    <!-- Question breakdown -->
    @if ($latest->answers_data)
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white">Détail par question</h2>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach ($latest->answers_data as $i => $item)
            <div class="px-6 py-4">
                <div class="flex items-start gap-3">
                    @if ($item['is_correct'])
                        <svg class="flex-shrink-0 mt-0.5" width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="#12b76a"/><path d="M8 12l3 3 5-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @else
                        <svg class="flex-shrink-0 mt-0.5" width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="#f04438"/><path d="M8 8l8 8M16 8l-8 8" stroke="white" stroke-width="2" stroke-linecap="round"/></svg>
                    @endif
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $i + 1 }}. {{ $item['question_text'] }}</p>
                        @if ($item['explanation'])
                            <p class="mt-1 text-xs text-brand-600 dark:text-brand-400 italic">{{ $item['explanation'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Actions -->
    <div class="flex justify-between gap-3">
        <a href="{{ route('employee.modules.show', $module) }}"
            class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
            ← Retour au module
        </a>
        @php $canRetry = $latest->attempt_number < $quiz->max_attempts && !$latest->passed; @endphp
        @if ($canRetry)
            <a href="{{ route('employee.modules.quiz', $module) }}"
                class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                Nouvelle tentative
            </a>
        @else
            <a href="{{ route('employee.dashboard') }}"
                class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                Tableau de bord
            </a>
        @endif
    </div>
</div>
@endsection
