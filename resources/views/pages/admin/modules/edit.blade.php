@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ tab: '{{ session('tab', 'info') }}' }">

    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.modules.index') }}"
            class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5M12 5l-7 7 7 7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">{{ $module->title }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Éditer le module</p>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-400">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-400">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabs -->
    <div class="border-b border-gray-200 dark:border-gray-800">
        <nav class="flex gap-1 -mb-px">
            @foreach (['info' => 'Informations', 'resources' => 'Ressources', 'quiz' => 'Quiz', 'assign' => 'Assignation'] as $key => $label)
            <button @click="tab = '{{ $key }}'"
                :class="tab === '{{ $key }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400'"
                class="border-b-2 px-4 py-2.5 text-sm font-medium transition whitespace-nowrap">
                {{ $label }}
                @if ($key === 'resources') <span class="ml-1 text-xs text-gray-400">({{ $module->resources->count() }})</span> @endif
                @if ($key === 'assign') <span class="ml-1 text-xs text-gray-400">({{ $module->users->count() }})</span> @endif
            </button>
            @endforeach
        </nav>
    </div>

    <!-- ── Tab: Informations ─────────────────────────────────────────────── -->
    <div x-show="tab === 'info'">
        <div class="max-w-2xl rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-error-200 bg-error-50 p-4 dark:border-error-500/20 dark:bg-error-500/10">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm text-error-600 dark:text-error-400">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.modules.update', $module) }}" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Titre <span class="text-error-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $module->title) }}"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 resize-none">{{ old('description', $module->description) }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Type</label>
                        <select name="type" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="obligatoire" {{ old('type', $module->type) === 'obligatoire' ? 'selected' : '' }}>Obligatoire</option>
                            <option value="optionnel"   {{ old('type', $module->type) === 'optionnel'   ? 'selected' : '' }}>Optionnel</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Échéance</label>
                        <input type="date" name="deadline" value="{{ old('deadline', $module->deadline?->format('Y-m-d')) }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $module->is_active) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                    <label for="is_active" class="text-sm text-gray-700 dark:text-gray-400">Module actif</label>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Tab: Ressources ──────────────────────────────────────────────── -->
    <div x-show="tab === 'resources'" class="space-y-4">

        <!-- Upload form -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-4">Ajouter une ressource</h2>
            <form method="POST" action="{{ route('admin.modules.resources.store', $module) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Titre <span class="text-error-500">*</span></label>
                        <input type="text" name="title" placeholder="Ex : Introduction au phishing"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" required />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Type <span class="text-error-500">*</span></label>
                        <select name="type" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="video">Vidéo</option>
                            <option value="pdf">PDF</option>
                            <option value="fiche">Fiche</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Fichier <span class="text-error-500">*</span> <span class="text-xs text-gray-400">(max 100 Mo)</span></label>
                        <input type="file" name="file" accept="video/*,.pdf,.html,.htm"
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm text-gray-800 file:mr-4 file:rounded file:border-0 file:bg-brand-50 file:px-3 file:py-1 file:text-xs file:font-medium file:text-brand-600 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" required />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Durée (secondes, vidéo uniquement)</label>
                        <input type="number" name="duration" min="1" placeholder="Ex : 300"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                        Uploader
                    </button>
                </div>
            </form>
        </div>

        <!-- Resource list -->
        @if ($module->resources->isNotEmpty())
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-white">Ressources du module</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($module->resources as $resource)
                <div class="flex items-center justify-between px-6 py-3 gap-4">
                    <div class="flex items-center gap-3">
                        @php
                            $icon = match($resource->type) {
                                'video' => '<svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M15 10l4.553-2.277A1 1 0 0121 8.678v6.644a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                                'pdf'   => '<svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"/></svg>',
                                default => '<svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
                            };
                        @endphp
                        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">{!! $icon !!}</div>
                        <div>
                            <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $resource->title }}</p>
                            <p class="text-xs text-gray-500">{{ strtoupper($resource->type) }} @if ($resource->duration) · {{ gmdate('i:s', $resource->duration) }} @endif</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.modules.resources.destroy', [$module, $resource]) }}" onsubmit="return confirm('Supprimer cette ressource ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-error-500 hover:text-error-700 transition">Supprimer</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- ── Tab: Quiz ────────────────────────────────────────────────────── -->
    <div x-show="tab === 'quiz'" class="space-y-4" x-data="quizBuilder()">

        @if (!$module->quiz)
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-4">Créer un quiz</h2>
            <form method="POST" action="{{ route('admin.modules.quiz.store', $module) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Titre <span class="text-error-500">*</span></label>
                        <input type="text" name="title" placeholder="Ex : Quiz — Phishing" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Score de réussite (%) <span class="text-error-500">*</span></label>
                        <input type="number" name="pass_score" value="70" min="1" max="100" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Tentatives max <span class="text-error-500">*</span></label>
                        <input type="number" name="max_attempts" value="3" min="1" max="10" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Durée limite (min)</label>
                        <input type="number" name="time_limit" placeholder="Illimité" min="1"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <input type="checkbox" name="shuffle_questions" id="shuffle" value="1" checked class="w-4 h-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                    <label for="shuffle" class="text-sm text-gray-700 dark:text-gray-400">Mélanger les questions</label>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">Créer le quiz</button>
                </div>
            </form>
        </div>
        @else

        {{-- Quiz settings --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-white">{{ $module->quiz->title }}</h2>
                <form method="POST" action="{{ route('admin.modules.quiz.destroy', [$module, $module->quiz]) }}" onsubmit="return confirm('Supprimer ce quiz et toutes ses questions ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-error-500 hover:text-error-700">Supprimer le quiz</button>
                </form>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Réussite : {{ $module->quiz->pass_score }}% &middot; Max {{ $module->quiz->max_attempts }} tentatives
                @if ($module->quiz->time_limit) &middot; {{ $module->quiz->time_limit }} min @endif
                &middot; {{ $module->quiz->questions->count() }} question(s)
            </p>
        </div>

        {{-- Add question --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-4">Ajouter une question</h2>
            <form method="POST" action="{{ route('admin.modules.quiz.questions.store', [$module, $module->quiz]) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Question <span class="text-error-500">*</span></label>
                    <textarea name="text" rows="2" placeholder="Quelle est la meilleure façon d'identifier un email de phishing ?" required
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 resize-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Type</label>
                        <select name="type" x-model="qtype" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="qcm">QCM (plusieurs réponses)</option>
                            <option value="reponse_unique">Réponse unique</option>
                            <option value="vrai_faux">Vrai / Faux</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Explication (après réponse)</label>
                        <input type="text" name="explanation" placeholder="Optionnel"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                    </div>
                </div>

                {{-- Dynamic answers --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-400">Réponses <span class="text-error-500">*</span></label>
                        <template x-if="qtype !== 'vrai_faux'">
                            <button type="button" @click="addAnswer()" class="text-xs text-brand-500 hover:text-brand-600">+ Ajouter une réponse</button>
                        </template>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(ans, i) in answers" :key="i">
                            <div class="flex items-center gap-3">
                                <input :type="qtype === 'qcm' ? 'checkbox' : 'checkbox'" x-model="ans.is_correct" class="w-4 h-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                                <input type="text" x-model="ans.text" :placeholder="'Réponse ' + (i+1)" required
                                    class="flex-1 h-9 rounded-lg border border-gray-300 bg-transparent px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                                <template x-if="answers.length > 2 && qtype !== 'vrai_faux'">
                                    <button type="button" @click="removeAnswer(i)" class="text-gray-400 hover:text-error-500 transition">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    </button>
                                </template>
                                {{-- Hidden inputs for form submission --}}
                                <input type="hidden" :name="'answers[' + i + '][text]'" :value="ans.text" />
                                <input type="hidden" :name="'answers[' + i + '][is_correct]'" :value="ans.is_correct ? '1' : '0'" />
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">Ajouter la question</button>
                </div>
            </form>
        </div>

        {{-- Existing questions --}}
        @if ($module->quiz->questions->isNotEmpty())
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-white">Questions existantes</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($module->quiz->questions as $q)
                <div class="px-6 py-4">
                    <div class="flex items-start justify-between gap-4 mb-2">
                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $loop->iteration }}. {{ $q->text }}</p>
                        <form method="POST" action="{{ route('admin.modules.quiz.questions.destroy', [$module, $module->quiz, $q]) }}" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-error-500 hover:text-error-700 flex-shrink-0">Supprimer</button>
                        </form>
                    </div>
                    <div class="space-y-1">
                        @foreach ($q->answers as $a)
                        <div class="flex items-center gap-2">
                            @if ($a->is_correct)
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="#3ea574" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @else
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><path d="M6 18L18 6M6 6l12 12" stroke="#9ca3af" stroke-width="2" stroke-linecap="round"/></svg>
                            @endif
                            <span class="text-xs {{ $a->is_correct ? 'text-success-600 dark:text-success-400 font-medium' : 'text-gray-500' }}">{{ $a->text }}</span>
                        </div>
                        @endforeach
                    </div>
                    @if ($q->explanation)
                        <p class="mt-2 text-xs text-gray-400 italic">Explication : {{ $q->explanation }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @endif {{-- end @if (!$module->quiz) --}}
    </div>

    <!-- ── Tab: Assignation ─────────────────────────────────────────────── -->
    <div x-show="tab === 'assign'" class="space-y-4" x-data="{ assignType: 'users' }">

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-4">Assigner le module</h2>
            <form method="POST" action="{{ route('admin.modules.assignments.store', $module) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Assigner à</label>
                        <select name="assign_type" x-model="assignType" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="users">Employé(s) spécifique(s)</option>
                            <option value="team">Toute une équipe</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Échéance personnalisée</label>
                        <input type="date" name="due_date"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                </div>

                <div x-show="assignType === 'users'">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Employés</label>
                    <div class="max-h-48 overflow-y-auto rounded-lg border border-gray-300 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($allUsers as $emp)
                        <label class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 dark:hover:bg-white/[0.02] cursor-pointer">
                            <input type="checkbox" name="user_ids[]" value="{{ $emp->id }}"
                                {{ in_array($emp->id, $assignedIds) ? 'disabled checked' : '' }}
                                class="w-4 h-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                            <div class="min-w-0">
                                <p class="text-sm text-gray-800 dark:text-white truncate">{{ $emp->name }}</p>
                                <p class="text-xs text-gray-500">{{ $emp->team?->name ?? 'Sans équipe' }}</p>
                            </div>
                            @if (in_array($emp->id, $assignedIds))
                                <span class="ml-auto text-xs text-success-500">Déjà assigné</span>
                            @endif
                        </label>
                        @endforeach
                    </div>
                </div>

                <div x-show="assignType === 'team'">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Équipe</label>
                    <select name="team_id" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">— Choisir une équipe —</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }} ({{ $team->members->count() }} membres)</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">Assigner</button>
                </div>
            </form>
        </div>

        {{-- Current assignments --}}
        @if ($module->users->isNotEmpty())
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-sm font-semibold text-gray-800 dark:text-white">Employés assignés ({{ $module->users->count() }})</h2>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($module->users as $emp)
                <div class="flex items-center justify-between px-6 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-800 dark:text-white">{{ $emp->name }}</p>
                        <p class="text-xs text-gray-500">{{ $emp->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.modules.assignments.destroy', [$module, $emp]) }}" onsubmit="return confirm('Retirer cette assignation ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-error-500 hover:text-error-700 transition">Retirer</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

</div>

@push('scripts')
<script>
function quizBuilder() {
    return {
        qtype: 'qcm',
        answers: [
            { text: '', is_correct: false },
            { text: '', is_correct: false },
        ],
        addAnswer() {
            this.answers.push({ text: '', is_correct: false });
        },
        removeAnswer(i) {
            this.answers.splice(i, 1);
        },
        get computedAnswers() {
            if (this.qtype === 'vrai_faux') {
                return [
                    { text: 'Vrai', is_correct: false },
                    { text: 'Faux', is_correct: false },
                ];
            }
            return this.answers;
        },
    };
}
</script>
@endpush
@endsection
