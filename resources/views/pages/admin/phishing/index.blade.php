@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Campagnes phishing</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Gérez et lancez vos simulations de phishing.
            </p>
        </div>
        <a href="{{ route('admin.phishing.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Nouvelle campagne
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-400">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-white/[0.02]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Campagne</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Cibles</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ouvert</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Cliqué</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Signalé</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Auteur</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($campaigns as $c)
                    @php
                        $statusMap = [
                            'draft'     => ['lbl' => 'Brouillon', 'cls' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'],
                            'scheduled' => ['lbl' => 'Planifiée', 'cls' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/10 dark:text-warning-400'],
                            'active'    => ['lbl' => 'Active',    'cls' => 'bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400'],
                            'completed' => ['lbl' => 'Terminée',  'cls' => 'bg-success-50 text-success-600 dark:bg-success-500/10 dark:text-success-400'],
                            'cancelled' => ['lbl' => 'Annulée',   'cls' => 'bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400'],
                        ];
                        $sm = $statusMap[$c->status] ?? $statusMap['draft'];
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                        <td class="px-6 py-3">
                            <p class="font-medium text-gray-800 dark:text-white">{{ $c->title }}</p>
                            @if ($c->description)
                                <p class="text-xs text-gray-500 dark:text-gray-400 line-clamp-1">{{ $c->description }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sm['cls'] }}">
                                {{ $sm['lbl'] }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-gray-700 dark:text-gray-300">{{ $c->results_count }}</td>
                        <td class="px-6 py-3 text-gray-700 dark:text-gray-300">{{ $c->opened_count }}</td>
                        <td class="px-6 py-3 text-gray-700 dark:text-gray-300">{{ $c->clicked_count }}</td>
                        <td class="px-6 py-3 text-gray-700 dark:text-gray-300">{{ $c->reported_count }}</td>
                        <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $c->creator?->name ?? '—' }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @if (in_array($c->status, ['draft', 'scheduled']))
                                    <form method="POST" action="{{ route('admin.phishing.launch', $c) }}" onsubmit="return confirm('Lancer la campagne et envoyer les emails ?')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 text-xs font-medium text-white bg-brand-500 hover:bg-brand-600 rounded-lg px-3 py-1.5 transition">
                                            Lancer
                                        </button>
                                    </form>
                                @endif
                                @if ($c->status === 'active')
                                    <form method="POST" action="{{ route('admin.phishing.complete', $c) }}" onsubmit="return confirm('Marquer cette campagne comme terminée ?')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 text-xs font-medium text-success-600 border border-success-200 hover:bg-success-50 rounded-lg px-3 py-1.5 transition">
                                            Terminer
                                        </button>
                                    </form>
                                @endif
                                @if (in_array($c->status, ['completed', 'active']))
                                    <a href="{{ route('admin.phishing.report', $c) }}"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-brand-500 hover:text-brand-600">
                                        Rapport
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('admin.phishing.destroy', $c) }}" onsubmit="return confirm('Supprimer cette campagne ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-error-500 hover:text-error-700 transition">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-400">
                            <p class="text-sm">Aucune campagne phishing créée pour le moment.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
