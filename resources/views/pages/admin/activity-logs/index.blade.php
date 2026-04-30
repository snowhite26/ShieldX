@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">Journal d'activité</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Historique de toutes les actions sur la plateforme</p>
    </div>

    <!-- Filters -->
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500">Action</label>
            <select name="action" class="h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                <option value="">Toutes</option>
                @foreach ($actions as $a)
                    <option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500">Utilisateur</label>
            <select name="user_id" class="h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                <option value="">Tous</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500">Du</label>
            <input type="date" name="from" value="{{ request('from') }}" class="h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-gray-500">Au</label>
            <input type="date" name="to" value="{{ request('to') }}" class="h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-brand-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
        </div>
        <button type="submit" class="h-9 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white hover:bg-brand-600 transition">Filtrer</button>
        @if (request()->hasAny(['action', 'user_id', 'from', 'to']))
            <a href="{{ route('admin.activity-logs.index') }}" class="h-9 flex items-center px-4 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 transition">Réinitialiser</a>
        @endif
    </form>

    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-white/[0.02]">
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Utilisateur</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($logs as $log)
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">
                        <td class="px-6 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-3">
                            @if ($log->user)
                                <p class="font-medium text-gray-800 dark:text-white text-xs">{{ $log->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $log->user->role }}</p>
                            @else
                                <span class="text-xs text-gray-400">Système</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-xs text-gray-600 dark:text-gray-400 max-w-xs truncate">{{ $log->description }}</td>
                        <td class="px-6 py-3 text-xs text-gray-400 font-mono">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <p class="text-sm">Aucune entrée dans le journal.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
