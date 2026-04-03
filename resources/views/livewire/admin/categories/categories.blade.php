{{-- ======================== Page Layout Start From Here ======================== --}}
<div x-data x-init="$store.pageName = { name: 'Company'}">
    {{-- ======================== Page Header Start From Here ======================== --}}
    <div class="flex flex-wrap justify-between gap-6">
        {{-- Page Name  --}}
        <h1 class="text-gray-500 text-lg font-bold" x-cloak x-text="$store.pageName?.name ?? ''">
        </h1>
        {{-- Breadcrumb  --}}
        <nav>
            <ol class="flex items-center gap-1.5">
                <li>
                    <a class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400"
                        href="{{ route('admin.dashboard') }}">
                        Dashboard
                        <svg class="stroke-current" width="17" height="16" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5" />
                        </svg>

                    </a>
                </li>
                <li class="text-sm text-gray-800 dark:text-white/90" x-text="$store.pageName?.name ?? ''"></li>
            </ol>
        </nav>
    </div>
    {{-- ======================== Page Header End Here ======================== --}}

    <div class="flex-1 w-full bg-white rounded-lg min-h-[80vh]">
        {{-- ======================== Content Start From Here ======================== --}}
        <div class="px-4 py-4">
            {{-- Header with Create Button --}}
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Company</h2>
                    <p class="text-sm text-gray-600">Manage service Company</p>
                </div>
                <button wire:click="createCategory"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Create Company
                </button>
            </div>

            {{-- Search --}}
            <div class="mb-6">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" wire:model.live.debounce="search" id="search"
                    placeholder="Search by name or slug"
                    class="w-full max-w-md rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
            </div>

            {{-- Categories Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-600">
                    <thead class="border-b border-gray-300 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">ID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Name</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Slug</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Balance</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Description</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Active</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Balancable</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Service Types</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Services</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $category->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    <div class="flex gap-2 items-center">
                                        <img src="{{ file_path($category->logo) }}" alt="{{ $category->name }}"
                                            class="w-15 h-15">
                                        {{ $category->name }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs font-mono text-gray-600">{{ $category->slug }}</td>
                                <td class="px-4 py-3 text-sm">{{ number_format($category->balance, 2) }}</td>
                                <td class="px-4 py-3 text-sm max-w-xs truncate">{{ $category->description ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-3">
                                    <button wire:click="toggleActive({{ $category->id }})"
                                        class="px-3 py-1 rounded-full text-xs font-semibold {{ $category->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($category->is_balancable)
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            Yes
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                            No
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $category->service_types_count }}</td>
                                <td class="px-4 py-3 text-sm">{{ $category->services_count }}</td>
                                <td class="px-4 py-3">
                                    <button wire:click="editCategory({{ $category->id }})"
                                        class="text-blue-600 hover:text-blue-800 text-sm">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                    No company found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Create/Edit Category Modal --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-gray-600/50 bg-opacity-50 overflow-y-auto h-full w-full z-50 shadow-lg"
            id="category-modal">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ $editingCategory ? 'Edit Company' : 'Create Company' }}
                    </h3>

                    <form wire:submit="saveCategory" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" wire:model="name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('name')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Slug</label>
                                <input type="text" wire:model="slug"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('slug')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Balance</label>
                                <input type="number" step="0.01" wire:model="balance"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('balance')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex items-center space-x-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Active</label>
                                    <input type="checkbox" wire:model="isActive" class="mt-1">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Balancable</label>
                                    <input type="checkbox" wire:model="isBalancable" class="mt-1">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                            @error('description')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 gap-1 mb-2">
                            <label class="block text-sm font-medium text-gray-900" for="logo">Logo
                                <span class="size-6 text-red-500 mr-1.5">*</span> </label>
                            <input wire:model="logo" id="logo" type="hidden" />
                            <div wire:click="$dispatch('openMediaPicker', { target: 'logo', multiple: false,type: 'image' })"
                                class=" min-h-30 bg-gray-200 border border-gray-300 rounded-lg shadow-sm w-full
                        grid  place-content-center {{ $logo ? '' : ' cursor-pointer' }}">
                                @if ($logo)
                                    @if (is_array($logo))
                                        @foreach ($logo as $logo_item)
                                            <div class="relative inline-block m-2 h-25">
                                                <img src="{{ file_path($logo_item) }}"
                                                    class="h-full rounded border replace-video-preview">
                                                <button type="button"
                                                    wire:click="removeMedia('logo', '{{ $logo_item }}')"
                                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center">
                                                    ✕
                                                </button>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="relative inline-block m-2">
                                            <img src="{{ file_path($logo) }}"
                                                class="w-full max-h-10  rounded border">
                                            <button type="button"
                                                wire:click="removeMedia('logo', '{{ $logo }}')"
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center">
                                                ✕
                                            </button>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-gray-500">Click to Upload Image</span>
                                @endif
                            </div>
                            @error('logo')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" wire:click="closeModal"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                {{ $editingCategory ? 'Update' : 'Create' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
    {{--  Media Picker Modal --}}
    @livewire('admin.file.media-picker', ['mediapickerModal' => false])
</div>
