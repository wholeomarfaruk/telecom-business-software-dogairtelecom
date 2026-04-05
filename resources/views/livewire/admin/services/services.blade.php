{{-- ======================== Page Layout Start From Here ======================== --}}
<div x-data x-init="$store.pageName = { name: 'Services', slug: 'services' }">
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
            {{-- Filters --}}
            <div class="mb-6 space-y-4">
                {{-- Search --}}
                <div class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-64">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" wire:model.live.debounce="search" id="search"
                            placeholder="Search by name, UID, or USSD"
                            class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                    </div>

                    {{-- Category Filter --}}
                    <div class="min-w-48">
                        <label for="categoryFilter" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select wire:model.live="categoryFilter" id="categoryFilter"
                            class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Service Type Filter --}}
                    <div class="min-w-48">
                        <label for="serviceTypeFilter" class="block text-sm font-medium text-gray-700 mb-1">Service Type</label>
                        <select wire:model.live="serviceTypeFilter" id="serviceTypeFilter"
                            class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            <option value="">All Service Types</option>
                            @foreach($serviceTypes as $serviceType)
                                <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Active Filter --}}
                    <div class="min-w-32">
                        <label for="activeFilter" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select wire:model.live="activeFilter" id="activeFilter"
                            class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            <option value="">All</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    {{-- Hidden Filter --}}
                    <div class="min-w-32">
                        <label for="hiddenFilter" class="block text-sm font-medium text-gray-700 mb-1">Visibility</label>
                        <select wire:model.live="hiddenFilter" id="hiddenFilter"
                            class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            <option value="">All</option>
                            <option value="visible">Visible</option>
                            <option value="hidden">Hidden</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Services Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-600">
                    <thead class="border-b border-gray-300 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">ID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Name</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Service UID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Category</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Service Type</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">USSD</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">PIN</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Active</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Hidden</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Updated</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($services as $service)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $service->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    <div class="flex gap-2 items-center">
                                        <img src="{{ asset($service->logo) }}" alt="{{ $service->name }}" class="w-15 h-15">
                                        {{ $service->name }}
                                    </div> 
                                </td>
                                <td class="px-4 py-3 text-xs font-mono text-gray-600">{{ $service->service_uid }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-sm">{{ $service->category->name ?? 'N/A' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm">{{ $service->serviceType->name ?? 'N/A' }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs font-mono">{{ $service->ussd ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    @if($service->pin)
                                        <span class="text-xs">●●●●</span>
                                    @else
                                        <span class="text-xs text-gray-400">Not set</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <button wire:click="toggleActive({{ $service->id }})"
                                        class="px-3 py-1 rounded-full text-xs font-semibold {{ $service->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    @if($service->is_hidden)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                            Hidden
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            Visible
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">
                                    {{ $service->updated_at->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <button wire:click="editService({{ $service->id }})"
                                            class="text-blue-600 hover:text-blue-800 text-sm">
                                            Edit
                                        </button>
                                        <button wire:click="openPinModal({{ $service->id }})"
                                            class="text-orange-600 hover:text-orange-800 text-sm">
                                            PIN
                                        </button>
                                        <button wire:click="toggleHidden({{ $service->id }})"
                                            class="text-purple-600 hover:text-purple-800 text-sm">
                                            {{ $service->is_hidden ? 'Show' : 'Hide' }}
                                        </button>
                                        @if($service->json_instruction)
                                            <button wire:click="viewJsonInstruction({{ $service->id }})"
                                                class="text-green-600 hover:text-green-800 text-sm">
                                                Inst
                                            </button>
                                        @endif
                                        @if($service->json_data)
                                            <button wire:click="viewJsonData({{ $service->id }})"
                                                class="text-indigo-600 hover:text-indigo-800 text-sm">
                                                Data
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                    No services found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Edit Service Modal --}}
    @if($showEditModal)
        <div class="fixed inset-0 bg-gray-600/50 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="edit-modal">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ $editingService ? 'Edit Service' : 'Create Service' }}
                    </h3>

                    <form wire:submit="updateService" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" wire:model="editName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('editName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Service UID</label>
                                <input type="text" wire:model="editServiceUid" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('editServiceUid') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select wire:model.live="editCategoryId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('editCategoryId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Service Type</label>
                                <select wire:key="service-type-{{ $this->editCategoryId }}" wire:model="editServiceTypeId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">Select Service Type</option>
                                    @foreach($categoryserviceTypes as $serviceType)
                                        <option value="{{ $serviceType->id }}" {{ $this->editServiceTypeId == $serviceType->id ? 'selected' : '' }}>{{ $serviceType->name }}</option>
                                    @endforeach
                                </select>
                                @error('editServiceTypeId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">USSD</label>
                                <input type="text" wire:model="editUssd" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('editUssd') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fee Type</label>
                                <select wire:model="editFeeType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">No fee</option>
                                    <option value="flat">Flat</option>
                                    <option value="percentage">Percentage</option>
                                    <option value="manual">Manual</option>
                                </select>
                                @error('editFeeType') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fee Rate</label>
                                <input type="number" step="0.0001" wire:model="editFeeRate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('editFeeRate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Commission Type</label>
                                <select wire:model="editCommissionType" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">No commission</option>
                                    <option value="flat">Flat</option>
                                    <option value="percentage">Percentage</option>
                                    <option value="manual">Manual</option>
                                </select>
                                @error('editCommissionType') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Commission Rate</label>
                                <input type="number" step="0.0001" wire:model="editCommissionRate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @error('editCommissionRate') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Commission Receive Mode</label>
                                <select wire:model="editCommissionReceiveMode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">Not set</option>
                                    <option value="inline">Inline</option>
                                    <option value="deferred">Deferred</option>
                                </select>
                                @error('editCommissionReceiveMode') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Active</label>
                                <input type="checkbox" wire:model="editIsActive" class="mt-1">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Hidden</label>
                                <input type="checkbox" wire:model="editIsHidden" class="mt-1">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                    <input type="checkbox" wire:model="editFeeEditable" class="rounded border-gray-300 shadow-sm">
                                    Fee Editable
                                </label>
                            </div>

                            <div>
                                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                    <input type="checkbox" wire:model="editAutoApplyCommission" class="rounded border-gray-300 shadow-sm">
                                    Auto Apply Commission
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">JSON Instruction</label>
                            <textarea wire:model="editJsonInstruction" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                            @error('editJsonInstruction') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">JSON Data</label>
                            <textarea wire:model="editJsonData" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                            @error('editJsonData') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" wire:click="closeEditModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- PIN Update Modal --}}
    @if($showPinModal)
        <div class="fixed inset-0 bg-gray-600/50 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="pin-modal">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Update PIN</h3>

                    <form wire:submit="updatePin" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">New PIN</label>
                            <input type="password" wire:model="newPin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('newPin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Confirm PIN</label>
                            <input type="password" wire:model="confirmPin" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('confirmPin') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" wire:click="closePinModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700">
                                Update PIN
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- JSON Instruction Modal --}}
    @if($showInstructionModal)
        <div class="fixed inset-0 bg-gray-600/50 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="instruction-modal">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">JSON Instruction</h3>
                    <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto text-sm">{{ $jsonContent }}</pre>
                    <div class="flex justify-end pt-4">
                        <button wire:click="closeJsonModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- JSON Data Modal --}}
    @if($showDataModal)
        <div class="fixed inset-0 bg-gray-600/50 bg-opacity-50 overflow-y-auto h-full w-full z-50" id="data-modal">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">JSON Data</h3>
                    <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto text-sm">{{ $jsonContent }}</pre>
                    <div class="flex justify-end pt-4">
                        <button wire:click="closeJsonModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
