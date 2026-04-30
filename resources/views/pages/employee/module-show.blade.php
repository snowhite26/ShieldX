@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('employee.modules') }}"
            class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5M12 5l-7 7 7 7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">{{ $module->title }}</h1>
            @if ($module->description)
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5 line-clamp-2">{{ $module->description }}</p>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-400">
            {{ session('success') }}
        </div>
    @endif

    <!-- Progress bar -->
    @php
        $rate      = (int) round((float) ($progress->completion_rate ?? 0));
        $status    = $progress->status ?? 'not_started';
        $barColor  = match($status) {
            'completed'   => 'bg-success-500',
            'in_progress' => 'bg-brand-500',
            'failed'      => 'bg-error-500',
            default       => 'bg-gray-400',
        };
    @endphp
    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]" id="progress-card">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Progression globale</span>
            <span class="text-sm font-bold text-gray-800 dark:text-white" id="progress-pct">{{ $rate }}%</span>
        </div>
        <div class="h-3 w-full rounded-full bg-gray-100 dark:bg-gray-800">
            <div class="h-3 rounded-full transition-all {{ $barColor }}" id="progress-bar" style="width: {{ $rate }}%"></div>
        </div>
        <div class="mt-3 flex flex-wrap gap-4 text-xs text-gray-500 dark:text-gray-400">
            <span>{{ $module->resources->count() }} ressource(s)</span>
            <span id="done-count">{{ count($completedResourceIds) }}</span> <span>complétée(s)</span>
            @if ($module->quiz)
                <span>&middot; Quiz · {{ $module->quiz->questions->count() }} question(s)</span>
            @endif
        </div>
    </div>

    <!-- Resources -->
    @if ($module->resources->isNotEmpty())
    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white">Ressources</h2>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @foreach ($module->resources as $resource)
            @php
                $done      = in_array($resource->id, $completedResourceIds);
                $typeColor = match($resource->type) {
                    'video' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/10',
                    'pdf'   => 'bg-error-50 text-error-500 dark:bg-error-500/10',
                    default => 'bg-warning-50 text-warning-500 dark:bg-warning-500/10',
                };
            @endphp
            <div id="res-{{ $resource->id }}">

                <!-- Row header -->
                <div class="flex items-center justify-between px-6 py-4 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-10 h-10 rounded-xl {{ $typeColor }} flex-shrink-0">
                            @if ($resource->type === 'video')
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M15 10l4.553-2.277A1 1 0 0121 8.678v6.644a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @elseif ($resource->type === 'pdf')
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"/></svg>
                            @else
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $resource->title }}</p>
                            <p class="text-xs text-gray-500">{{ strtoupper($resource->type) }}
                                @if ($resource->duration) · {{ gmdate('i:s', $resource->duration) }} @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Completed badge -->
                        <span class="done-badge {{ $done ? 'inline-flex' : 'hidden' }} items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium bg-success-50 text-success-600 dark:bg-success-500/10 dark:text-success-400">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Complété
                        </span>

                        @if ($resource->type === 'video')
                            {{-- Video: toggle inline player --}}
                            <button
                                onclick="toggleVideo({{ $resource->id }})"
                                id="btn-{{ $resource->id }}"
                                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition {{ $done ? 'border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400' : 'bg-brand-500 text-white hover:bg-brand-600' }}">
                                <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" fill="currentColor"/><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5"/></svg>
                                {{ $done ? 'Revoir' : 'Regarder' }}
                            </button>
                        @else
                            {{-- PDF / fiche: open in new tab, mark done on first click --}}
                            <a href="{{ Storage::url($resource->file_path) }}" target="_blank"
                                data-resource-id="{{ $resource->id }}"
                                data-done="{{ $done ? '1' : '0' }}"
                                data-type="document"
                                class="doc-link inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-medium transition {{ $done ? 'border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400' : 'bg-brand-500 text-white hover:bg-brand-600' }}">
                                {{ $resource->type === 'pdf' ? 'Ouvrir' : 'Consulter' }}
                                <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Inline video player (hidden by default) --}}
                @if ($resource->type === 'video')
                <div id="player-{{ $resource->id }}" class="hidden px-6 pb-5">
                    <div class="rounded-xl overflow-hidden bg-black">
                        <video
                            id="video-{{ $resource->id }}"
                            data-resource-id="{{ $resource->id }}"
                            data-done="{{ $done ? '1' : '0' }}"
                            class="w-full max-h-[480px]"
                            controls
                            controlslist="nodownload"
                            preload="metadata">
                            <source src="{{ Storage::url($resource->file_path) }}" type="video/mp4">
                            Votre navigateur ne supporte pas la lecture vidéo.
                        </video>
                    </div>
                    @if (!$done)
                    <p class="mt-2 text-xs text-gray-400 flex items-center gap-1">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        La vidéo sera marquée comme complétée automatiquement à la fin.
                    </p>
                    @endif
                </div>
                @endif

            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Quiz -->
    @if ($module->quiz)
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-gray-800 dark:text-white">{{ $module->quiz->title }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ $module->quiz->questions->count() }} question(s) · Réussite : {{ $module->quiz->pass_score }}%
                    @if ($module->quiz->time_limit) · {{ $module->quiz->time_limit }} min @endif
                    · {{ $attemptCount }}/{{ $module->quiz->max_attempts }} tentative(s) utilisée(s)
                </p>
            </div>
            @if ($latestQuizResult)
                @if ($latestQuizResult->passed)
                    <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-medium bg-success-50 text-success-600 dark:bg-success-500/10 dark:text-success-400 flex-shrink-0">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Réussi ({{ round($latestQuizResult->score) }}%)
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400 flex-shrink-0">
                        Dernier score : {{ round($latestQuizResult->score) }}%
                    </span>
                @endif
            @endif
        </div>

        <div class="mt-5 flex gap-3">
            @if ($attemptCount < $module->quiz->max_attempts && !($latestQuizResult?->passed))
                <a href="{{ route('employee.modules.quiz', $module) }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                    {{ $attemptCount === 0 ? 'Commencer le quiz' : 'Nouvelle tentative' }}
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @elseif ($latestQuizResult?->passed)
                <a href="{{ route('employee.modules.quiz.result', $module) }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-success-200 bg-success-50 px-5 py-2.5 text-sm font-medium text-success-600 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-400 transition">
                    Voir les résultats
                </a>
            @else
                <button disabled class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-5 py-2.5 text-sm font-medium text-gray-400 cursor-not-allowed">
                    Limite de tentatives atteinte
                </button>
            @endif
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// ── Toggle inline video player ──────────────────────────────────────────
function toggleVideo(id) {
    const player = document.getElementById('player-' + id);
    const isHidden = player.classList.contains('hidden');
    player.classList.toggle('hidden', !isHidden);

    if (isHidden) {
        // Scroll smoothly to the player
        player.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
        // Pause when closing
        const video = document.getElementById('video-' + id);
        if (video) video.pause();
    }
}

// ── Mark resource complete & update UI ─────────────────────────────────
function markComplete(resourceId) {
    fetch('/employee/progress/resource/' + resourceId, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF }
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            const row = document.getElementById('res-' + resourceId);
            if (!row) return;

            // Show the badge
            const badge = row.querySelector('.done-badge');
            if (badge) { badge.classList.remove('hidden'); badge.classList.add('inline-flex'); }

            // Change button style to "Revoir / re-open" variant
            const btn = document.getElementById('btn-' + resourceId);
            if (btn) {
                btn.classList.remove('bg-brand-500', 'text-white', 'hover:bg-brand-600');
                btn.classList.add('border', 'border-gray-200', 'text-gray-600', 'hover:bg-gray-50',
                    'dark:border-gray-700', 'dark:text-gray-400');
                // Update label
                const label = btn.querySelector('svg + span') ?? btn.childNodes[btn.childNodes.length - 1];
                btn.lastChild.textContent = 'Revoir';
            }

            // Also restyle any doc links
            const docLink = row.querySelector('.doc-link');
            if (docLink) {
                docLink.classList.remove('bg-brand-500', 'text-white', 'hover:bg-brand-600');
                docLink.classList.add('border', 'border-gray-200', 'text-gray-600', 'hover:bg-gray-50',
                    'dark:border-gray-700', 'dark:text-gray-400');
            }

            // Hide the hint text inside the player
            const hint = document.querySelector('#player-' + resourceId + ' p.text-xs');
            if (hint) hint.remove();
        }
    })
    .catch(() => {});
}

// ── Videos: mark complete only after truly watching ────────────────────
document.querySelectorAll('video[data-resource-id]').forEach(video => {
    if (video.dataset.done === '1') return;

    let watchedSeconds = 0;
    let lastTimestamp  = null;

    video.addEventListener('play', function () {
        lastTimestamp = this.currentTime;
    });

    video.addEventListener('timeupdate', function () {
        if (lastTimestamp === null) return;
        const delta = this.currentTime - lastTimestamp;
        // Only accumulate small forward steps (ignore seeks)
        if (delta > 0 && delta < 1.5) watchedSeconds += delta;
        lastTimestamp = this.currentTime;
    });

    video.addEventListener('pause', function () {
        lastTimestamp = null;
    });

    video.addEventListener('ended', function () {
        lastTimestamp = null;
        const duration = this.duration;
        if (!duration || watchedSeconds < 1) return;
        // Require 80% of the video actually watched (not just seeked past)
        if (watchedSeconds / duration < 0.8) return;
        markComplete(this.dataset.resourceId);
    });
});

// ── Documents (PDF / fiche): mark complete on first click-open ────────
document.querySelectorAll('.doc-link').forEach(link => {
    link.addEventListener('click', function () {
        if (this.dataset.done === '1') return;
        markComplete(this.dataset.resourceId);
    });
});
</script>
@endpush
@endsection
