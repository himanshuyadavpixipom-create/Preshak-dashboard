<x-app-layout>
    <x-slot name="title">Client Groups</x-slot>
    <x-slot name="subtitle">Organize your clients into groups for targeted messaging.</x-slot>

    <!-- Top Action Bar -->
    <div class="mb-6 flex items-center justify-between gap-4">
        <a href="{{ route('groups.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-accent-600 border border-transparent rounded-lg font-semibold text-sm text-white tracking-wide hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-accent-500/50 transition-all shadow-sm shrink-0">
            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Group
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <x-section-card>
        @if($groups->isEmpty())
            <x-empty-state 
                title="No groups found" 
                description="Get started by creating a new group to categorize clients."
            >
                <x-slot name="icon">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </x-slot>
                <x-slot name="action">
                    <a href="{{ route('groups.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-accent-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-accent-700 transition-all shadow-sm">
                        Create Your First Group
                    </a>
                </x-slot>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 uppercase tracking-wider text-xs font-semibold sticky top-0 z-10">
                        <tr>
                            <th scope="col" class="px-6 py-4 rounded-tl-xl rounded-bl-xl">Name</th>
                            <th scope="col" class="px-6 py-4">Description</th>
                            <th scope="col" class="px-6 py-4">Members</th>
                            <th scope="col" class="px-6 py-4 rounded-tr-xl rounded-br-xl text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @foreach($groups as $group)
                            <tr class="odd:bg-white even:bg-slate-50/40 dark:odd:bg-slate-800 dark:even:bg-slate-800/60 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors duration-200">
                                <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">{{ $group->name }}</td>
                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400 max-w-xs truncate">{{ $group->description ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent-100 text-accent-800 dark:bg-accent-900/50 dark:text-accent-300">
                                        {{ $group->clients_count }} clients
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('groups.edit', $group) }}" class="text-slate-400 dark:text-slate-500 hover:text-accent-600 dark:hover:text-accent-400 transition-colors" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <form action="{{ route('groups.destroy', $group) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this group? Clients will not be deleted.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Delete">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-section-card>
</x-app-layout>
