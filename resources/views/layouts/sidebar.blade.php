<!-- Mobile Sidebar Overlay -->
<div 
    x-show="sidebarOpen" 
    style="display: none;"
    class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="sidebarOpen = false"
></div>

<!-- Sidebar -->
<aside
    class="fixed inset-y-0 left-0 z-50 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 transform transition-all duration-300 ease-in-out lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen flex flex-col shadow-sm"
    :class="{
        'w-64': !sidebarCollapsed || sidebarOpen, 
        'w-20': sidebarCollapsed && !sidebarOpen,
        'translate-x-0': sidebarOpen, 
        '-translate-x-full': !sidebarOpen
    }"
>
    <!-- Brand Area -->
    <div class="flex items-center justify-between h-20 px-4 border-b border-slate-200/60 dark:border-slate-800/80 bg-white dark:bg-slate-900">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden ml-2" :class="{'mx-auto ml-0': sidebarCollapsed && !sidebarOpen}">
            <span class="w-9 h-9 flex-shrink-0 rounded-xl bg-accent-600 dark:bg-accent-500 shadow-sm flex items-center justify-center">
                <x-application-logo class="w-4.5 h-4.5 text-white fill-current" style="width:1.15rem;height:1.15rem" />
            </span>
            <span x-show="!sidebarCollapsed || sidebarOpen" class="text-xl font-heading font-bold text-slate-900 dark:text-white tracking-tight whitespace-nowrap">Preshak</span>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 focus:outline-none">
            <x-icon name="x" class="w-6 h-6" :stroke-width="2" />
        </button>
    </div>

    <!-- Navigation Area -->
    <nav class="flex-1 flex flex-col px-3 py-6 overflow-y-auto overflow-x-hidden scrollbar-hide">
        <div class="space-y-1.5">
            <x-sidebar-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="dashboard" label="Dashboard" />
            <x-sidebar-link href="{{ route('clients.index') }}" :active="request()->routeIs('clients.*')" icon="users" label="Clients" />
            <x-sidebar-link href="{{ route('groups.index') }}" :active="request()->routeIs('groups.*')" icon="grid" label="Groups" />
            <x-sidebar-link href="{{ route('broadcasts.create') }}" :active="request()->routeIs('broadcasts.*')" icon="send" label="Broadcasts" />
            <x-sidebar-link href="{{ route('templates.index') }}" :active="request()->routeIs('templates.*')" icon="file-text" label="Templates" />
            <x-sidebar-link href="{{ route('logs.index') }}" :active="request()->routeIs('logs.*')" icon="list-checks" label="Delivery Logs" />
            <x-sidebar-link href="{{ route('festivals.index') }}" :active="request()->routeIs('festivals.*')" icon="party" label="Festivals" />
        </div>

        <!-- mt-auto pins Configuration to the bottom of the nav, right above the account footer,
             instead of leaving one large undifferentiated gap below Festivals. -->
        <div class="mt-auto pt-6">
            <div class="pt-4 border-t border-slate-200/60 dark:border-slate-800/80 space-y-1.5">
                <div x-show="!sidebarCollapsed || sidebarOpen" class="px-4 pb-1 text-xs font-semibold text-slate-400 uppercase tracking-wider">Configuration</div>
                <x-sidebar-link href="{{ route('integrations.index') }}" :active="request()->routeIs('integrations.*')" icon="zap" label="Integrations" />
                <x-sidebar-link href="{{ route('settings.index') }}" :active="request()->routeIs('settings.*')" icon="settings" label="Settings" />
            </div>
        </div>
    </nav>

    <!-- Account Footer -->
    <div class="border-t border-slate-200/60 dark:border-slate-800/80 p-3">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors" :class="{'justify-center': sidebarCollapsed && !sidebarOpen}">
            <x-avatar :name="Auth::user()->name" size="sm" class="ring-2 ring-white dark:ring-slate-900" />
            <div x-show="!sidebarCollapsed || sidebarOpen" class="min-w-0 flex-1 text-left" style="display: block;">
                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ Auth::user()->email }}</p>
            </div>
        </a>
    </div>

    <!-- Collapse Toggle (Desktop only) -->
    <div class="hidden lg:flex items-center justify-center p-4 border-t border-slate-200/60 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900">
        <button @click="toggleSidebar()" class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/50 dark:hover:text-slate-300 dark:hover:bg-slate-800 transition-colors focus:outline-none">
            <svg x-show="!sidebarCollapsed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>
            <svg x-show="sidebarCollapsed" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
        </button>
    </div>
</aside>
