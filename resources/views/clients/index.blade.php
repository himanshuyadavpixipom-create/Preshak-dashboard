<x-app-layout>
    <x-slot name="title">Clients</x-slot>
    <x-slot name="subtitle">Manage your client base and their important dates.</x-slot>

    <!-- Top Action Bar -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <!-- Search Bar -->
        <form action="{{ route('clients.index') }}" method="GET" class="w-full sm:max-w-md relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <x-icon name="search" class="h-5 w-5 text-slate-400" :stroke-width="2" />
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or phone..."
                   class="block w-full pl-10 pr-3 py-2 border border-slate-300 dark:border-slate-700 rounded-lg leading-5 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-accent-500 focus:border-accent-500 sm:text-sm transition-colors duration-200">
        </form>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2">
            <!-- Import Form -->
            <form action="{{ route('clients.import') }}" method="POST" enctype="multipart/form-data" class="hidden" id="importForm">
                @csrf
                <input type="file" name="csv_file" id="csv_file" accept=".csv" onchange="document.getElementById('importForm').submit();">
            </form>

            <button onclick="document.getElementById('csv_file').click();" class="inline-flex items-center justify-center px-3 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm shrink-0" title="Import CSV">
                <x-icon name="upload" class="w-4 h-4 mr-1.5" :stroke-width="2" />
                Import
            </button>

            <!-- Export -->
            <a href="{{ route('clients.export') }}" class="inline-flex items-center justify-center px-3 py-2 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg font-semibold text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm shrink-0" title="Export CSV">
                <x-icon name="download" class="w-4 h-4 mr-1.5" :stroke-width="2" />
                Export
            </a>

            <!-- Add Button -->
            <a href="{{ route('clients.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-accent-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-accent-700 transition-all shadow-sm shrink-0">
                <x-icon name="plus" class="w-5 h-5 mr-1 -ml-1" :stroke-width="2" />
                Add Client
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <x-section-card>
        @if($clients->isEmpty())
            <x-empty-state
                title="No clients found"
                description="Get started by adding a new client to your CRM."
            >
                <x-slot name="icon">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </x-slot>
                <x-slot name="action">
                    <a href="{{ route('clients.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-accent-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-accent-700 transition-all shadow-sm">
                        Add Your First Client
                    </a>
                </x-slot>
            </x-empty-state>
        @else
            <!-- Responsive Table Wrapper -->
            <div class="-mx-6 -my-6 sm:-mx-8 overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full divide-y divide-slate-200/80 dark:divide-slate-700/50">
                        <thead>
                            <tr class="bg-slate-50/50 dark:bg-slate-800/50 sticky top-0 z-10">
                                <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Client</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Contact</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Important Dates</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Policy</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-6">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                            @foreach($clients as $client)
                                <tr class="odd:bg-white even:bg-slate-50/40 dark:odd:bg-slate-800 dark:even:bg-slate-800/60 hover:bg-slate-100 dark:hover:bg-slate-700/40 transition-colors">
                                    <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm">
                                        <div class="flex items-center">
                                            <x-avatar :name="$client->name" />
                                            <div class="ml-4">
                                                <div class="font-medium text-slate-900 dark:text-white">{{ $client->name }}</div>
                                                @if($client->company_name)
                                                    <div class="text-slate-500 dark:text-slate-400">{{ $client->company_name }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500 dark:text-slate-400">
                                        @if($client->email)
                                            <div class="flex items-center mb-1">
                                                <x-icon name="mail" class="w-4 h-4 mr-1.5 text-slate-400 dark:text-slate-500" :stroke-width="1.75" />
                                                {{ $client->email }}
                                            </div>
                                        @endif
                                        @if($client->phone)
                                            <div class="flex items-center">
                                                <x-icon name="phone" class="w-4 h-4 mr-1.5 text-slate-400 dark:text-slate-500" :stroke-width="1.75" />
                                                {{ $client->phone }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500 dark:text-slate-400">
                                        @if($client->birthday)
                                            <div class="flex items-center mb-1" title="Birthday">
                                                <x-icon name="gift" class="w-4 h-4 mr-1.5 text-rose-400" :stroke-width="1.75" />
                                                {{ $client->birthday->format('M j, Y') }}
                                            </div>
                                        @else
                                            <span class="text-slate-300 dark:text-slate-600">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500 dark:text-slate-400">
                                        @if($client->policy_name || $client->policy_number)
                                            <div class="font-medium text-slate-700 dark:text-slate-300">{{ $client->policy_name ?? 'Policy' }}</div>
                                            <div class="text-xs">{{ $client->policy_number }}</div>
                                        @else
                                            <span class="text-slate-300 dark:text-slate-600">-</span>
                                        @endif
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="{{ route('clients.edit', $client) }}" class="text-accent-600 dark:text-accent-400 hover:text-accent-900 dark:hover:text-accent-300 transition-colors">Edit</a>
                                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this client? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 transition-colors">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6 border-t border-slate-100 dark:border-slate-700 pt-6">
                {{ $clients->links() }}
            </div>
        @endif
    </x-section-card>
</x-app-layout>
