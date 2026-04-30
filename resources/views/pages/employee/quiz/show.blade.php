@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="quizTimer({{ $quiz->time_limit ? $quiz->time_limit * 60 : 'null' }})">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('employee.modules.show', $module) }}"
                class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5M12 5l-7 7 7 7"/></svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">{{ $quiz->title }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                    {{ $questions->count() }} question(s) · Réussite : {{ $quiz->pass_score }}%
                    · Tentative {{ $attemptCount + 1 }}/{{ $quiz->max_attempts }}
                </p>
            </div>
        </div>

        @if ($quiz->time_limit)
        <div :class="timeLeft <= 60 ? 'border-error-200 bg-error-50 text-error-600 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-400' : 'border-gray-200 bg-white text-gray-800 dark:border-gray-800 dark:bg-white/[0.03] dark:text-white'"
            class="flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-bold transition-colors">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span x-text="formatTime()"></span>
        </div>
        @endif
    </div>

    <!-- Quiz form -->
    <form id="quizForm" method="POST" action="{{ route('employee.modules.quiz.submit', $module) }}" class="space-y-5">
        @csrf
        <input type="hidden" name="started_at" :value="startedAt" />

        @foreach ($questions as $i => $q)
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm font-semibold text-gray-800 dark:text-white mb-1">
                <span class="text-brand-500">{{ $i + 1 }}.</span> {{ $q->text }}
            </p>
            @if ($q->type === 'qcm')
                <p class="text-xs text-gray-400 mb-3">Plusieurs réponses possibles</p>
            @elseif ($q->type === 'vrai_faux')
                <p class="text-xs text-gray-400 mb-3">Vrai ou Faux</p>
            @else
                <p class="text-xs text-gray-400 mb-3">Une seule réponse correcte</p>
            @endif

            <div class="space-y-2">
                @foreach ($q->answers as $a)
                <label class="flex items-center gap-3 rounded-lg border border-gray-200 dark:border-gray-700 px-4 py-3 cursor-pointer hover:bg-gray-50 dark:hover:bg-white/[0.02] transition has-[:checked]:border-brand-400 has-[:checked]:bg-brand-50 dark:has-[:checked]:border-brand-500/30 dark:has-[:checked]:bg-brand-500/5">
                    @if ($q->type === 'qcm')
                        <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $a->id }}"
                            class="w-4 h-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 focus:ring-offset-0" />
                    @else
                        <input type="radio" name="answers[{{ $q->id }}][]" value="{{ $a->id }}"
                            class="w-4 h-4 border-gray-300 text-brand-500 focus:ring-brand-500 focus:ring-offset-0" />
                    @endif
                    <span class="text-sm text-gray-800 dark:text-white">{{ $a->text }}</span>
                </label>
                @endforeach
            </div>
        </div>
        @endforeach

        <div class="flex justify-between items-center">
            <p class="text-sm text-gray-400">Répondez à toutes les questions avant de soumettre.</p>
            <button type="submit"
                onclick="return confirm('Soumettre le quiz ? Vous ne pourrez plus modifier vos réponses.')"
                class="rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                Soumettre le quiz
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function quizTimer(limitSeconds) {
    return {
        startedAt: new Date().toISOString(),
        timeLeft:  limitSeconds,
        interval:  null,
        init() {
            if (limitSeconds === null) return;
            this.interval = setInterval(() => {
                this.timeLeft--;
                if (this.timeLeft <= 0) {
                    clearInterval(this.interval);
                    document.getElementById('quizForm').submit();
                }
            }, 1000);
        },
        formatTime() {
            if (this.timeLeft === null) return '';
            const m = Math.floor(this.timeLeft / 60);
            const s = this.timeLeft % 60;
            return String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        },
    };
}
</script>
@endpush
@endsection
