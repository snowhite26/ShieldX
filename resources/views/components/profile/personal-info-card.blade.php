@props(['user'])

<div class="p-5 border border-gray-200 rounded-2xl dark:border-gray-800 lg:p-6">
    <h4 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-6">
        Informations personnelles
    </h4>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-7 2xl:gap-x-32">
        <div>
            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Nom complet</p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $user->name }}</p>
        </div>

        <div>
            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Adresse email</p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $user->email }}</p>
        </div>

        <div>
            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Rôle</p>
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                {{ $user->role === 'admin'    ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400' :
                   ($user->role === 'manager' ? 'bg-warning-50 text-warning-600 dark:bg-warning-500/10 dark:text-warning-400' :
                                                'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400') }}">
                {{ ucfirst($user->role) }}
            </span>
        </div>

        @if ($user->team)
        <div>
            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Équipe</p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ $user->team->name }}</p>
        </div>
        @endif

        <div>
            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Statut du compte</p>
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                {{ $user->is_active
                    ? 'bg-success-50 text-success-600 dark:bg-success-500/10 dark:text-success-400'
                    : 'bg-error-50 text-error-600 dark:bg-error-500/10 dark:text-error-400' }}">
                {{ $user->is_active ? 'Actif' : 'Suspendu' }}
            </span>
        </div>

        <div>
            <p class="mb-2 text-xs leading-normal text-gray-500 dark:text-gray-400">Membre depuis</p>
            <p class="text-sm font-medium text-gray-800 dark:text-white/90">
                {{ $user->created_at->format('d/m/Y') }}
            </p>
        </div>
    </div>
</div>
