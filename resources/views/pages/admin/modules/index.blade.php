@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Modules de formation</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $modules->count() }} module(s) au total</p>
        </div>
        <a href="{{ route('admin.modules.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600 transition">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Nouveau module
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Titre</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Ressources</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Assigné à</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($modules as $module)
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                        <td class="px-6 py-3">
                            <p class="font-medium text-gray-800 dark:text-white">{{ $module->title }}</p>
                            @if ($module->deadline)
                                <p class="text-xs text-gray-500 mt-0.5">Échéance : {{ $module->deadline->format('d/m/Y') }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center">
                            @if ($module->type === 'obligatoire')
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">Obligatoire</span>
                            @else
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400">Optionnel</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-center text-gray-700 dark:text-gray-300">{{ $module->resources_count }}</td>
                        <td class="px-6 py-3 text-center text-gray-700 dark:text-gray-300">{{ $module->users_count }}</td>
                        <td class="px-6 py-3 text-center">
                            @if ($module->is_active)
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-success-50 text-success-600 dark:bg-success-500/10 dark:text-success-400">Actif</span>
                            @else
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">Inactif</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.modules.edit', $module) }}"
                                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">
                                    Éditer
                                </a>
                                <form method="POST" action="{{ route('admin.modules.destroy', $module) }}" onsubmit="return confirm('Supprimer ce module ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-error-200 px-3 py-1.5 text-xs font-medium text-error-600 hover:bg-error-50 dark:border-error-500/20 dark:text-error-400 transition">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <p class="text-sm">Aucun module créé pour le moment.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
