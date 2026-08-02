<x-app-layout>
    <x-slot name="title">App Settings</x-slot>
    <x-slot name="subtitle">Manage global web application preferences.</x-slot>

    <x-section-card title="Preferences">
        <div>
            <x-input-label value="Theme Preference" />
            <select x-model="theme" @change="updateTheme($el.value)" class="mt-1 block w-full max-w-xs py-2 px-3 shadow-sm sm:text-sm rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors">
                <option value="system">System Default</option>
                <option value="light">Light Mode</option>
                <option value="dark">Dark Mode</option>
            </select>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Updates immediately and saves securely in your active session.</p>
        </div>
    </x-section-card>
</x-app-layout>
