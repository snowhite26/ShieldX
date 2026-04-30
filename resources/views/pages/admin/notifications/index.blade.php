@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div>
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">Envoyer une notification</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Notifiez les employés et managers d'une échéance, d'une alerte ou d'une information.
        </p>
    </div>

    @if (session('success'))
    <div class="rounded-lg border border-success-200 bg-success-50 p-4 dark:border-success-500/20 dark:bg-success-500/10">
        <p class="text-sm text-success-600 dark:text-success-400">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Compose Form -->
        <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-base font-semibold text-gray-800 dark:text-white mb-5">Nouveau message</h2>

            @if ($errors->any())
            <div class="mb-5 rounded-lg border border-error-200 bg-error-50 p-4 dark:border-error-500/20 dark:bg-error-500/10">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-error-600 dark:text-error-400">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.notifications.store') }}"
                  x-data="{ target: '{{ old('target', 'all_employees') }}' }"
                  class="space-y-5">
                @csrf

                <!-- Title -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Titre <span class="text-error-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                        placeholder="Ex : Rappel formation phishing"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>

                <!-- Message -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Message <span class="text-error-500">*</span>
                    </label>
                    <textarea name="message" rows="4" required maxlength="1000"
                        placeholder="Détails de la notification..."
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">{{ old('message') }}</textarea>
                </div>

                <!-- Type -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Type <span class="text-error-500">*</span>
                    </label>
                    <select name="type"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="info"        {{ old('type') === 'info'        ? 'selected' : '' }}>Information</option>
                        <option value="reminder"    {{ old('type') === 'reminder'    ? 'selected' : '' }}>Rappel</option>
                        <option value="deadline"    {{ old('type') === 'deadline'    ? 'selected' : '' }}>Échéance</option>
                        <option value="alert"       {{ old('type') === 'alert'       ? 'selected' : '' }}>Alerte</option>
                        <option value="quiz_failed" {{ old('type') === 'quiz_failed' ? 'selected' : '' }}>Échec de quiz</option>
                    </select>
                </div>

                <!-- Target -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Destinataires <span class="text-error-500">*</span>
                    </label>
                    <select name="target" x-model="target"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="all_employees">Tous les employés</option>
                        <option value="all_managers">Tous les managers</option>
                        <option value="all">Tout le monde (employés + managers)</option>
                        <option value="team">Une équipe spécifique</option>
                        <option value="user">Un utilisateur spécifique</option>
                    </select>
                </div>

                <!-- Team selector -->
                <div x-show="target === 'team'" x-cloak>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Équipe <span class="text-error-500">*</span>
                    </label>
                    <select name="team_id"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">— Sélectionner une équipe —</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- User selector -->
                <div x-show="target === 'user'" x-cloak>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Utilisateur <span class="text-error-500">*</span>
                    </label>
                    <select name="user_id"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">— Sélectionner un utilisateur —</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ ucfirst($u->role) }}) — {{ $u->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Optional link -->
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Lien optionnel <span class="text-gray-400 font-normal">(URL vers une page interne ou externe)</span>
                    </label>
                    <input type="text" name="link" value="{{ old('link') }}" maxlength="500"
                        placeholder="/employee/modules ou https://..."
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>

                <!-- Submit -->
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                        class="flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Envoyer
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent sent -->
        <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-base font-semibold text-gray-800 dark:text-white">Dernières notifications</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">20 plus récentes (toutes confondues)</p>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-gray-800 max-h-[600px] overflow-y-auto custom-scrollbar">
                @forelse ($recentNotifications as $n)
                <div class="px-6 py-4">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $n->title }}</p>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium flex-shrink-0
                            @switch($n->type)
                                @case('reminder')    bg-warning-50 text-warning-600 dark:bg-warning-500/10 dark:text-warning-400 @break
                                @case('quiz_failed') bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400 @break
                                @case('alert')       bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400 @break
                                @case('deadline')    bg-warning-50 text-warning-600 dark:bg-warning-500/10 dark:text-warning-400 @break
                                @default             bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400
                            @endswitch">
                            {{ $n->type }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $n->message }}</p>
                    <div class="flex items-center gap-2 mt-2 text-[11px] text-gray-400">
                        <span>→ {{ $n->user?->name ?? 'Utilisateur supprimé' }}</span>
                        <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                        <span>{{ $n->created_at->diffForHumans() }}</span>
                        @if ($n->read_at)
                            <span class="w-1 h-1 bg-gray-400 rounded-full"></span>
                            <span class="text-success-500">lu</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-gray-400">
                    <p class="text-sm">Aucune notification envoyée pour le moment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
