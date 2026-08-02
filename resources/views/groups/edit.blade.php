<x-app-layout>
    <x-slot name="title">Edit Group</x-slot>
    <x-slot name="subtitle">Update details for the {{ $group->name }} group.</x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('groups.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Groups
            </a>
        </div>

        <x-section-card>
            <form action="{{ route('groups.update', $group) }}" method="POST" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Group Name *" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $group->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="Description" />
                    <textarea name="description" id="description" rows="3"
                              class="mt-1 block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 shadow-sm sm:text-sm transition-colors">{{ old('description', $group->description) }}</textarea>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Optional. Briefly describe the purpose of this group.</p>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="pt-4 flex items-center justify-end border-t border-slate-100 dark:border-slate-700 gap-4">
                    <a href="{{ route('groups.index') }}" class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Cancel
                    </a>
                    <x-primary-button x-bind:disabled="submitting">
                        <span x-text="submitting ? 'Updating...' : 'Update Group'">Update Group</span>
                    </x-primary-button>
                </div>
            </form>
        </x-section-card>
    </div>
</x-app-layout>
