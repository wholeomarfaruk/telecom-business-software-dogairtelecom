<div x-data x-init="$store.pageName = { name: 'Service Types', slug: 'service-types' }">
    <div class="flex flex-wrap justify-between gap-6">
        <h1 class="text-gray-500 text-lg font-bold" x-cloak x-text="$store.pageName?.name ?? ''"></h1>
        <nav>
            <ol class="flex items-center gap-1.5">
                <li>
                    <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400" href="{{ route('admin.dashboard') }}">Dashboard
                        <svg class="stroke-current" width="17" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5" /></svg>
                    </a>
                </li>
                <li class="text-sm text-gray-800 dark:text-white/90" x-text="$store.pageName?.name ?? ''"></li>
            </ol>
        </nav>
    </div>

    <div class="flex-1 w-full bg-white rounded-lg min-h-[80vh]">
        <div class="px-4 py-4">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Service Type</h2>
                    <p class="text-sm text-gray-600">Manage service types under categories</p>
                </div>
                <button wire:click="createServiceType" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Create Service Type</button>
            </div>

            <div class="mb-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" wire:model.live.debounce="search" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm" placeholder="Name or slug" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select wire:model.live="categoryFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            <option value="">All categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-600">
                    <thead class="border-b border-gray-300 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">ID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Name</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Slug</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Sort Order</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Services</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Active</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($serviceTypes as $type)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 text-gray-900">{{ $type->id }}</td>
                                <td class="px-4 py-3 text-gray-900">{{ $type->name }}</td>
                                <td class="px-4 py-3 text-xs font-mono text-gray-600">{{ $type->slug }}</td>
                                <td class="px-4 py-3">{{ $type->sort_order }}</td>
                                <td class="px-4 py-3">{{ $type->services_count }}</td>
                                <td class="px-4 py-3">
                                    <button wire:click="toggleActive({{ $type->id }})" class="px-3 py-1 rounded-full text-xs font-semibold {{ $type->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                        {{ $type->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button wire:click="editServiceType({{ $type->id }})" class="text-blue-600 hover:text-blue-800 text-sm">Edit</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500">No service types found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($showModal)
                <div class="fixed inset-0 bg-gray-600/50 overflow-y-auto h-full w-full z-50" id="service-type-modal">
                    <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                        <div class="mt-3">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">{{ $editingServiceType ? 'Edit Service Type' : 'Create Service Type' }}</h3>

                            <form wire:submit.prevent="saveServiceType" class="space-y-4">
                                <div class="grid grid-cols-1 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Name</label>
                                        <input type="text" wire:model="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2" />
                                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Slug</label>
                                        <input type="text" wire:model="slug" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2" />
                                        @error('slug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Sort Order</label>
                                        <input type="number" min="0" wire:model="sortOrder" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2" />
                                        @error('sortOrder') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2"></textarea>
                                    @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>

                                <div class="flex items-center gap-4">
                                    <label class="block text-sm font-medium text-gray-700">Active</label>
                                    <input type="checkbox" wire:model="isActive" class="mt-1" />
                                </div>

                                <div class="flex justify-end gap-3 pt-4">
                                    <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>