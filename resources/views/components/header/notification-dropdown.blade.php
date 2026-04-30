{{-- Notification Dropdown — wired to backend via AppServiceProvider view composer --}}
{{-- Receives: $headerNotifications (Collection), $unreadCount (int) --}}

@php
    $typeStyles = [
        'reminder'    => ['icon' => 'clock', 'class' => 'bg-warning-50 text-warning-500 dark:bg-warning-500/10 dark:text-warning-400'],
        'quiz_failed' => ['icon' => 'x',     'class' => 'bg-error-50 text-error-500 dark:bg-error-500/10 dark:text-error-400'],
        'alert'       => ['icon' => 'alert', 'class' => 'bg-error-50 text-error-500 dark:bg-error-500/10 dark:text-error-400'],
        'deadline'    => ['icon' => 'flag',  'class' => 'bg-warning-50 text-warning-500 dark:bg-warning-500/10 dark:text-warning-400'],
        'info'        => ['icon' => 'info',  'class' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400'],
    ];
@endphp

<div class="relative" x-data="{
    dropdownOpen: false,
    toggleDropdown() { this.dropdownOpen = !this.dropdownOpen; },
    closeDropdown()  { this.dropdownOpen = false; }
}" @click.away="closeDropdown()">

    <!-- Bell button -->
    <button
        class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-dark-900 h-11 w-11 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
        @click="toggleDropdown()"
        type="button"
        aria-label="Notifications">

        @if ($unreadCount > 0)
            <span class="absolute -right-0.5 -top-0.5 z-10 flex min-w-[18px] h-[18px] items-center justify-center rounded-full bg-brand-500 px-1 text-[10px] font-semibold text-white">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                <span class="absolute inline-flex w-full h-full bg-brand-500 rounded-full opacity-60 animate-ping -z-10"></span>
            </span>
        @endif

        <svg class="fill-current" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                d="M10.75 2.29248C10.75 1.87827 10.4143 1.54248 10 1.54248C9.58583 1.54248 9.25004 1.87827 9.25004 2.29248V2.83613C6.08266 3.20733 3.62504 5.9004 3.62504 9.16748V14.4591H3.33337C2.91916 14.4591 2.58337 14.7949 2.58337 15.2091C2.58337 15.6234 2.91916 15.9591 3.33337 15.9591H4.37504H15.625H16.6667C17.0809 15.9591 17.4167 15.6234 17.4167 15.2091C17.4167 14.7949 17.0809 14.4591 16.6667 14.4591H16.375V9.16748C16.375 5.9004 13.9174 3.20733 10.75 2.83613V2.29248ZM14.875 14.4591V9.16748C14.875 6.47509 12.6924 4.29248 10 4.29248C7.30765 4.29248 5.12504 6.47509 5.12504 9.16748V14.4591H14.875ZM8.00004 17.7085C8.00004 18.1228 8.33583 18.4585 8.75004 18.4585H11.25C11.6643 18.4585 12 18.1228 12 17.7085C12 17.2943 11.6643 16.9585 11.25 16.9585H8.75004C8.33583 16.9585 8.00004 17.2943 8.00004 17.7085Z" fill="" />
        </svg>
    </button>

    <!-- Dropdown -->
    <div
        x-show="dropdownOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute -right-[240px] mt-[17px] flex h-[480px] w-[350px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark sm:w-[380px] lg:right-0">

        <!-- Header -->
        <div class="flex items-center justify-between pb-3 mb-3 border-b border-gray-100 dark:border-gray-800">
            <div class="flex items-center gap-2">
                <h5 class="text-lg font-semibold text-gray-800 dark:text-white/90">Notifications</h5>
                @if ($unreadCount > 0)
                    <span class="inline-flex items-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                        {{ $unreadCount }} non lue{{ $unreadCount > 1 ? 's' : '' }}
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-1">
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}" class="m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="rounded-md px-2 py-1 text-xs font-medium text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-500/10"
                            title="Tout marquer comme lu">
                            Tout lire
                        </button>
                    </form>
                @endif
                <button @click="closeDropdown()" class="text-gray-500 dark:text-gray-400" type="button" aria-label="Fermer">
                    <svg class="fill-current" width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M6.21967 7.28131C5.92678 6.98841 5.92678 6.51354 6.21967 6.22065C6.51256 5.92775 6.98744 5.92775 7.28033 6.22065L11.999 10.9393L16.7176 6.22078C17.0105 5.92789 17.4854 5.92788 17.7782 6.22078C18.0711 6.51367 18.0711 6.98855 17.7782 7.28144L13.0597 12L17.7782 16.7186C18.0711 17.0115 18.0711 17.4863 17.7782 17.7792C17.4854 18.0721 17.0105 18.0721 16.7176 17.7792L11.999 13.0607L7.28033 17.7794C6.98744 18.0722 6.51256 18.0722 6.21967 17.7794C5.92678 17.4865 5.92678 17.0116 6.21967 16.7187L10.9384 12L6.21967 7.28131Z" fill="" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- List -->
        <ul class="flex flex-col h-auto overflow-y-auto custom-scrollbar">
            @forelse ($headerNotifications as $n)
                @php
                    $style    = $typeStyles[$n->type] ?? $typeStyles['info'];
                    $isUnread = is_null($n->read_at);
                @endphp
                <li>
                    <form method="POST" action="{{ route('notifications.read', $n) }}" class="m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="w-full text-left flex gap-3 rounded-lg border-b border-gray-100 p-3 hover:bg-gray-50 dark:border-gray-800 dark:hover:bg-white/5 {{ $isUnread ? 'bg-brand-50/40 dark:bg-brand-500/5' : '' }}">

                            <!-- Type icon -->
                            <span class="flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-full {{ $style['class'] }}">
                                @switch($style['icon'])
                                    @case('clock')
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('x')
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('alert')
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('flag')
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M3 21V4h13l-2 4 2 4H5v9H3z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @default
                                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                @endswitch
                            </span>

                            <span class="flex-1 min-w-0">
                                <span class="flex items-center gap-1.5">
                                    <span class="block text-sm font-medium text-gray-800 dark:text-white/90 truncate">
                                        {{ $n->title }}
                                    </span>
                                    @if ($isUnread)
                                        <span class="flex-shrink-0 h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                                    @endif
                                </span>
                                <span class="block mt-0.5 text-xs text-gray-500 dark:text-gray-400 line-clamp-2">
                                    {{ $n->message }}
                                </span>
                                <span class="block mt-1 text-[11px] text-gray-400">
                                    {{ $n->created_at->diffForHumans() }}
                                </span>
                            </span>
                        </button>
                    </form>
                </li>
            @empty
                <li class="flex flex-col items-center justify-center text-center py-10 text-gray-400">
                    <svg width="40" height="40" fill="none" viewBox="0 0 24 24" class="mb-2 text-gray-300">
                        <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <p class="text-sm">Aucune notification</p>
                </li>
            @endforelse
        </ul>
    </div>
</div>
