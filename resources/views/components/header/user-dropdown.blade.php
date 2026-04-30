<div class="relative" x-data="{
    dropdownOpen: false,
    toggleDropdown() { this.dropdownOpen = !this.dropdownOpen; },
    closeDropdown() { this.dropdownOpen = false; }
}" @click.away="closeDropdown()">

    <!-- User Button -->
    <button class="flex items-center text-gray-700 dark:text-gray-400"
        @click.prevent="toggleDropdown()" type="button">
        <span class="mr-3 flex items-center justify-center overflow-hidden rounded-full h-10 w-10 bg-brand-500 text-white font-semibold text-sm">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </span>
        <span class="hidden sm:block mr-1 font-medium text-theme-sm">
            {{ auth()->user()->name ?? 'User' }}
        </span>
        <svg class="w-5 h-5 transition-transform duration-200" :class="{ 'rotate-180': dropdownOpen }"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <!-- Dropdown -->
    <div x-show="dropdownOpen"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 mt-[17px] flex w-[260px] flex-col rounded-2xl border border-gray-200 bg-white p-3 shadow-theme-lg dark:border-gray-800 dark:bg-gray-dark z-50"
        style="display: none;">

        <!-- User Info -->
        <div class="pb-3 border-b border-gray-200 dark:border-gray-800">
            <span class="block font-medium text-gray-700 text-theme-sm dark:text-gray-300">
                {{ auth()->user()->name }}
            </span>
            <span class="mt-0.5 block text-theme-xs text-gray-500 dark:text-gray-400">
                {{ auth()->user()->email }}
            </span>
            <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                @if(auth()->user()->role === 'admin') bg-purple-100 text-purple-700 dark:bg-purple-500/15 dark:text-purple-400
                @elseif(auth()->user()->role === 'manager') bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400
                @else bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-400
                @endif">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        <!-- Menu Items -->
        <ul class="flex flex-col gap-1 py-3 border-b border-gray-200 dark:border-gray-800">
            <li>
                <a href="{{ route('profile') }}"
                    class="flex items-center gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                    <svg class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300" width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 3.5C7.30558 3.5 3.5 7.30558 3.5 12C3.5 14.1526 4.3002 16.1184 5.61936 17.616C6.17279 15.3096 8.24852 13.5955 10.7246 13.5955H13.2746C15.7509 13.5955 17.8268 15.31 18.38 17.6167C19.6996 16.119 20.5 14.153 20.5 12C20.5 7.30558 16.6944 3.5 12 3.5Z" fill="currentColor"/>
                    </svg>
                    Mon profil
                </a>
            </li>
        </ul>

        <!-- Sign Out -->
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button type="submit"
                class="flex items-center w-full gap-3 px-3 py-2 font-medium text-gray-700 rounded-lg group text-theme-sm hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300">
                <svg class="text-gray-500 group-hover:text-gray-700 dark:group-hover:text-gray-300" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Déconnexion
            </button>
        </form>
    </div>
</div>
