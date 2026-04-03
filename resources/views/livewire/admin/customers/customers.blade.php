<div x-data x-init="$store.pageName = { name: 'Manage Customers', slug: 'customers' }">
    <div class="flex flex-wrap justify-between gap-6">
        <h1 class="text-gray-500 text-lg font-bold" x-cloak x-text="$store.pageName?.name ?? ''"></h1>
        <nav>
            <ol class="flex items-center gap-1.5">
                <li>
                    <a class="inline-flex items-center gap-1.5 text-sm text-gray-500" href="{{ route('admin.dashboard') }}">
                        Dashboard
                        <svg class="stroke-current" width="17" height="16" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </li>
                <li class="text-sm text-gray-800" x-text="$store.pageName?.name ?? ''"></li>
            </ol>
        </nav>
    </div>

    <div class="flex-1 w-full bg-white rounded-lg min-h-[80vh]">
        <div class="grid grid-cols-2 gap-4 px-4 py-4">
            <div>
                <label for="search">
                    <div class="relative">
                        <input id="search" type="text" wire:model.live.debounce="search" placeholder="Search by Name, Email, Phone"
                            class="mt-0.5 w-full rounded border-gray-300 px-2 py-2 shadow-sm sm:text-sm">
                    </div>
                </label>
            </div>
            <div class="flex gap-4 justify-end items-end mt-2">
                <select wire:model.live="statusFilter"
                    class="rounded border-gray-300 px-2 py-2 shadow-sm text-sm">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="blocked">Blocked</option>
                </select>
                @if (auth()->user()?->can('customer.create') || auth()->user()?->hasRole('superadmin'))
                    <button wire:click="openCreateModal" type="button"
                        class="rounded border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 cursor-pointer">
                        Add Customer
                    </button>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm mx-4">
            <table class="min-w-full divide-y-2 divide-gray-200">
                <thead>
                    <tr class="*:font-medium *:text-gray-900">
                        <th class="px-3 py-2 whitespace-nowrap">Name</th>
                        <th class="px-3 py-2 whitespace-nowrap">Contact</th>
                        <th class="px-3 py-2 whitespace-nowrap">Balance</th>
                        <th class="px-3 py-2 whitespace-nowrap">Status</th>
                        <th class="px-3 py-2 whitespace-nowrap">Data Entries</th>
                        <th class="px-3 py-2 whitespace-nowrap">Created</th>
                        <th class="px-3 py-2 whitespace-nowrap text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 whitespace-nowrap">
                                <div class="flex gap-2 items-center">
                                    @if ($customer->image)
                                        <img alt="{{ $customer->name }}" src="{{ file_path($customer->image) }}"
                                            class="size-10 rounded-full object-cover">
                                    @else
                                        <div class="size-10 rounded-full bg-gray-300 flex items-center justify-center text-white font-bold">
                                            {{ substr($customer->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <span class="font-semibold">{{ $customer->name }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap text-xs">
                                @if ($customer->email)
                                    <p class="text-gray-600">{{ $customer->email }}</p>
                                @endif
                                <p class="text-gray-500">{{ $customer->country_code }} {{ $customer->phone }}</p>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap font-semibold">{{ number_format($customer->balance, 2) }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                @if ($customer->status === 'active')
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Active</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">Blocked</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $customer->customer_data_count }}</td>
                            <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $customer->created_at?->format('d-m-Y') }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <div class="inline-flex">
                                    @if (auth()->user()?->can('customer.view') || auth()->user()?->hasRole('superadmin'))
                                        <button wire:click="viewCustomer({{ $customer->id }})"
                                            class="rounded-l-sm border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                                            View
                                        </button>
                                    @endif
                                    @if (auth()->user()?->can('customer.edit') || auth()->user()?->hasRole('superadmin'))
                                        <button wire:click="openEditModal({{ $customer->id }})"
                                            class="-ml-px border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                                            Edit
                                        </button>
                                    @endif
                                    @if (auth()->user()?->can('customer.delete') || auth()->user()?->hasRole('superadmin'))
                                        <button x-data
                                            @click="Swal.fire({title:'Are you sure?',text:'This customer and all related data will be permanently deleted!',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Yes, delete customer!'}).then((result)=>{if(result.isConfirmed){$wire.deleteCustomer({{ $customer->id }})}})"
                                            class="-ml-px rounded-r-sm border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-gray-500">No customers found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-4">{{ $customers->links() }}</div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showCustomerModal') }" x-show="modalOpen" x-transition
        class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between">
                <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">{{ $editingCustomerId ? 'Edit Customer' : 'Add Customer' }}</h2>
                <button wire:click="closeCustomerModal" type="button"
                    class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none"
                    aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="saveCustomer" class="space-y-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-900">Name</label>
                    <input wire:model="newCustomerName" type="text" placeholder="Enter customer name"
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('newCustomerName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Email</label>
                        <input wire:model="newCustomerEmail" type="email" placeholder="Enter email"
                            class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        @error('newCustomerEmail') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Phone</label>
                        <input wire:model="newCustomerPhone" type="tel" placeholder="Enter phone"
                            class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        @error('newCustomerPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Country Code</label>
                        <input wire:model="newCustomerCountryCode" type="text" placeholder="+88"
                            class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        @error('newCustomerCountryCode') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Balance</label>
                        <input wire:model="newCustomerBalance" type="number" step="0.01" placeholder="0.00"
                            class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        @error('newCustomerBalance') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-900">Address</label>
                    <input wire:model="newCustomerAddress" type="text" placeholder="Enter address"
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('newCustomerAddress') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <x-media-picker-field field="newCustomerImage" label="Upload Image" :value="$newCustomerImage" :required="false"
                    :multiple="false" type="image" placeholder="Click to Upload Image" />

                <div>
                    <label class="block text-sm font-medium text-gray-900">Status</label>
                    <select wire:model="newCustomerStatus" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        <option value="active">Active</option>
                        <option value="blocked">Blocked</option>
                    </select>
                    @error('newCustomerStatus') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-900">Note</label>
                    <textarea wire:model="newCustomerNote" rows="3" placeholder="Enter note"
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                    @error('newCustomerNote') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-900">JSON Data (Optional)</label>
                    <textarea wire:model="newCustomerJsonData" rows="4" placeholder='{"key":"value"}'
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2 font-mono text-sm"></textarea>
                    @error('newCustomerJsonData') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="block flex-1 rounded-lg border border-indigo-600 bg-indigo-600 px-12 py-3 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer">
                        {{ $editingCustomerId ? 'Update Customer' : 'Create Customer' }}
                    </button>
                    <button wire:click="closeCustomerModal" type="button"
                        class="block flex-1 rounded-lg border border-gray-300 bg-white px-12 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showDetailModal') }" x-show="modalOpen" x-transition
        class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4 overflow-auto" role="dialog" aria-modal="true">
        <div class="w-full max-w-3xl rounded-lg bg-white p-6 shadow-lg my-4">
            <div class="flex items-start justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">Customer Details</h2>
                <button wire:click="closeDetailModal" type="button"
                    class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none"
                    aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        @if ($selectedCustomer && $selectedCustomer->image)
                            <img src="{{ file_path($selectedCustomer->image) }}" alt="{{ $selectedCustomer->name }}"
                                class="rounded-lg w-32 h-32 object-cover">
                        @else
                            <div class="w-32 h-32 rounded-lg bg-gray-300 flex items-center justify-center text-3xl text-white font-bold">
                                {{ $selectedCustomer ? substr($selectedCustomer->name, 0, 1) : '' }}
                            </div>
                        @endif
                    </div>
                    <div class="md:col-span-2 space-y-2">
                        <div>
                            <dt class="text-xs font-semibold text-gray-600 uppercase">Name</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ $selectedCustomer?->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-600 uppercase">Email</dt>
                            <dd class="text-gray-700">{{ $selectedCustomer?->email ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-600 uppercase">Phone</dt>
                            <dd class="text-gray-700">{{ $selectedCustomer?->country_code }} {{ $selectedCustomer?->phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-gray-600 uppercase">Balance</dt>
                            <dd class="text-lg font-semibold text-green-600">{{ number_format($selectedCustomer?->balance ?? 0, 2) }}</dd>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                    <div>
                        <dt class="text-xs font-semibold text-gray-600 uppercase">Address</dt>
                        <dd class="text-gray-700">{{ $selectedCustomer?->address ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold text-gray-600 uppercase">Status</dt>
                        <dd>{{ $selectedCustomer?->status ?? 'N/A' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-xs font-semibold text-gray-600 uppercase">Note</dt>
                        <dd class="text-gray-700 text-sm">{{ $selectedCustomer?->note ?? 'No note' }}</dd>
                    </div>
                    @if ($selectedCustomer?->json_data)
                        <div class="col-span-2">
                            <dt class="text-xs font-semibold text-gray-600 uppercase">JSON Data</dt>
                            <pre class="text-xs bg-white p-3 border rounded overflow-x-auto">{{ json_encode($selectedCustomer->json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-4">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Customer Data</h3>
                    @if (auth()->user()?->can('customer_data.create') || auth()->user()?->can('customer.create') || auth()->user()?->hasRole('superadmin'))
                        <button wire:click="openAddDataModal" type="button"
                            class="rounded border border-indigo-600 bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer">
                            Add Data
                        </button>
                    @endif
                </div>

                @if ($customerDataItems->count() > 0)
                    <div class="space-y-3 max-h-[45vh] overflow-y-auto pr-1">
                        @foreach ($customerDataItems as $data)
                            <div class="p-3 border border-gray-200 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2">
                                    <div><dt class="text-xs font-semibold text-gray-600">Name</dt><dd class="font-semibold">{{ $data->name }}</dd></div>
                                    <div><dt class="text-xs font-semibold text-gray-600">Service Type</dt><dd class="text-sm text-gray-700">{{ $data->serviceType?->name ?? 'N/A' }}</dd></div>
                                    <div class="md:col-span-2"><dt class="text-xs font-semibold text-gray-600">Value</dt><dd class="text-sm text-gray-700 break-all">{{ $data->value ?? 'N/A' }}</dd></div>
                                </div>
                                @if ($data->image || $data->document)
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 border-t pt-2 mb-2">
                                        <div>
                                            <dt class="text-xs font-semibold text-gray-600">Image</dt>
                                            @if ($data->image)
                                                <a href="{{ file_path($data->image) }}" target="_blank" class="inline-block mt-1">
                                                    <img src="{{ file_path($data->image) }}" alt="{{ $data->name }}" class="h-16 w-16 rounded object-cover border">
                                                </a>
                                            @else
                                                <dd class="text-sm text-gray-500">N/A</dd>
                                            @endif
                                        </div>
                                        <div>
                                            <dt class="text-xs font-semibold text-gray-600">Document</dt>
                                            @if ($data->document)
                                                <a href="{{ file_path($data->document) }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 underline">
                                                    View/Download Document
                                                </a>
                                            @else
                                                <dd class="text-sm text-gray-500">N/A</dd>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                @if ($data->note)
                                    <div class="text-xs text-gray-600 border-t pt-2"><strong>Note:</strong> {{ $data->note }}</div>
                                @endif
                                @if ($data->json_data)
                                    <div class="border-t pt-2 mt-2">
                                        <dt class="text-xs font-semibold text-gray-600">JSON Data</dt>
                                        <pre class="text-xs bg-gray-50 p-2 rounded border overflow-x-auto">{{ json_encode($data->json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                @endif
                                <div class="flex gap-2 pt-3 border-t mt-3">
                                    @if (auth()->user()?->can('customer_data.edit') || auth()->user()?->can('customer.edit') || auth()->user()?->hasRole('superadmin'))
                                        <button wire:click="openEditDataModal({{ $data->id }})" type="button"
                                            class="text-xs px-2 py-1 rounded border border-blue-300 text-blue-700 hover:bg-blue-50 cursor-pointer">Edit</button>
                                    @endif
                                    @if (auth()->user()?->can('customer_data.delete') || auth()->user()?->can('customer.delete') || auth()->user()?->hasRole('superadmin'))
                                        <button x-data
                                            @click="Swal.fire({title:'Delete?',text:'Delete this data entry?',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Delete'}).then((result)=>{if(result.isConfirmed){$wire.deleteCustomerData({{ $data->id }})}})"
                                            type="button"
                                            class="text-xs px-2 py-1 rounded border border-red-300 text-red-700 hover:bg-red-50 cursor-pointer">Delete</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-8 text-gray-500">No customer data yet</div>
                @endif
            </div>

            <div class="flex gap-3 pt-4 border-t">
                <button wire:click="closeDetailModal" type="button"
                    class="block flex-1 rounded-lg border border-gray-300 bg-white px-12 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                    Close
                </button>
            </div>
        </div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showDataModal') }" x-show="modalOpen" x-transition
        class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between">
                <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">{{ $editingDataItemId ? 'Edit Customer Data' : 'Add Customer Data' }}</h2>
                <button wire:click="closeDataModal" type="button"
                    class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none"
                    aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="saveCustomerData" class="space-y-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-900">Service Type (Optional)</label>
                    <select wire:model="dataServiceTypeId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        <option value="">No Service Type</option>
                        @foreach ($serviceTypes as $serviceType)
                            <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                        @endforeach
                    </select>
                    @error('dataServiceTypeId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">Name</label>
                    <input wire:model="dataName" type="text" placeholder="e.g., Account Number, Meter ID"
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('dataName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">Value</label>
                    <textarea wire:model="dataValue" rows="3" placeholder="Enter value"
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                    @error('dataValue') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <x-media-picker-field field="dataImage" label="Data Image (Optional)" :value="$dataImage" :required="false"
                    :multiple="false" type="image" placeholder="Click to Upload Image" />
                <x-media-picker-field field="dataDocument" label="Data Document (Optional)" :value="$dataDocument"
                    :required="false" :multiple="false" type="" placeholder="Click to Upload Document" />

                <div>
                    <label class="block text-sm font-medium text-gray-900">Note (Optional)</label>
                    <textarea wire:model="dataNote" rows="2" placeholder="Enter note"
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                    @error('dataNote') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">JSON Data (Optional)</label>
                    <textarea wire:model="dataJsonData" rows="4" placeholder='{"key":"value"}'
                        class="mt-1 w-full rounded-lg border border-gray-300 p-2 font-mono text-sm"></textarea>
                    @error('dataJsonData') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="block flex-1 rounded-lg border border-indigo-600 bg-indigo-600 px-12 py-3 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer">
                        {{ $editingDataItemId ? 'Update Data' : 'Add Data' }}
                    </button>
                    <button wire:click="closeDataModal" type="button"
                        class="block flex-1 rounded-lg border border-gray-300 bg-white px-12 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
