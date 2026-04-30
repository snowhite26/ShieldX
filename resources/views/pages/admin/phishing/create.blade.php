@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{ targetType: 'all' }">

    <div class="flex items-center gap-4">
        <a href="{{ route('admin.phishing.index') }}"
            class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5M12 5l-7 7 7 7"/></svg>
        </a>
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Nouvelle campagne phishing</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Simulation de phishing pour sensibiliser vos équipes</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="rounded-lg border border-error-200 bg-error-50 p-4 dark:border-error-500/20 dark:bg-error-500/10">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm text-error-600 dark:text-error-400">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.phishing.store') }}" class="space-y-5">
        @csrf

        <!-- Infos générales -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-4">Informations générales</h2>
            <div class="space-y-4">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Titre de la campagne <span class="text-error-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Ex : Simulation Q2 2026" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Description</label>
                    <textarea name="description" rows="2" placeholder="Objectifs de la campagne…"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 resize-none">{{ old('description') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Module de redirection (après clic)</label>
                        <select name="redirect_module_id" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">— Aucun —</option>
                            @foreach ($modules as $mod)
                                <option value="{{ $mod->id }}" {{ old('redirect_module_id') == $mod->id ? 'selected' : '' }}>{{ $mod->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Planifier l'envoi (optionnel)</label>
                        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Template email -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-1">Template de l'email</h2>
            <p class="text-xs text-gray-400 mb-4">Utilisez <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">@{{name}}</code> pour le nom du destinataire et <code class="bg-gray-100 dark:bg-gray-800 px-1 rounded">@{{click_url}}</code> pour le lien piégé.</p>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nom de l'expéditeur <span class="text-error-500">*</span></label>
                        <input type="text" name="sender_name" value="{{ old('sender_name', 'Service IT') }}" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Email de l'expéditeur <span class="text-error-500">*</span></label>
                        <input type="email" name="sender_email" value="{{ old('sender_email', 'it@company.com') }}" required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Objet <span class="text-error-500">*</span></label>
                    <input type="text" name="email_subject" value="{{ old('email_subject', 'Action requise — Vérification de votre compte') }}" required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
                </div>
                    <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Corps de l'email (HTML autorisé) <span class="text-error-500">*</span></label>
                    @php
                        $defaultEmailBody = '<p>Bonjour {{name}},</p>
<p>Votre compte nécessite une vérification urgente. Veuillez cliquer sur le lien ci-dessous :</p>
<p><a href="{{click_url}}">Vérifier mon compte</a></p>
<p>Cordialement,<br>Le Service IT</p>';
                    @endphp
                    <textarea name="email_body" rows="8" required
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm font-mono text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 resize-y">{{ old('email_body', $defaultEmailBody) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Destinataires -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white mb-4">Destinataires</h2>
            <div class="space-y-4">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Cibler</label>
                    <select name="target_type" x-model="targetType" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="all">Tous les employés actifs</option>
                        <option value="team">Une équipe</option>
                        <option value="users">Sélection manuelle</option>
                    </select>
                </div>

                <div x-show="targetType === 'team'">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Équipe</label>
                    <select name="target_team_id" class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                        <option value="">— Choisir —</option>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="targetType === 'users'">
                    <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Employés</label>
                    <div class="max-h-48 overflow-y-auto rounded-lg border border-gray-300 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($users as $emp)
                        <label class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 dark:hover:bg-white/[0.02] cursor-pointer">
                            <input type="checkbox" name="target_user_ids[]" value="{{ $emp->id }}" class="w-4 h-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                            <span class="text-sm text-gray-800 dark:text-white">{{ $emp->name }}</span>
                            <span class="ml-auto text-xs text-gray-400">{{ $emp->email }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.phishing.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
                Annuler
            </a>
            <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
                Créer la campagne
            </button>
        </div>
    </form>
</div>
@endsection
