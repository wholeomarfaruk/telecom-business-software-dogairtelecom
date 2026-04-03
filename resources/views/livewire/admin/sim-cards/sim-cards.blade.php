   {{-- ======================== Page Layout Start From Here ======================== --}}
   <div x-data x-init="$store.pageName = { name: 'Manage SIM Cards', slug: 'sim-cards' }">
       {{-- ======================== Page Header Start From Here ======================== --}}
       <div class="flex flex-wrap justify-between gap-6 ">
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
                               fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                               class="size-6">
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
           <div class="grid grid-cols-2 gap-4 px-4 py-4 ">
               <div>
                   <label for="Search">
                       {{-- <span class="text-sm font-medium text-gray-700"> Search </span> --}}

                       <div class="relative">
                           <input type="text" wire:model.live.debounce="search" id="Search"
                               placeholder="Search by Name, Email"
                               class="mt-0.5 w-full rounded border-gray-300 px-2 py-2 shadow-sm sm:text-sm">

                           <span class="absolute inset-y-0 right-2 grid w-8 place-content-center">
                               <button type="button" aria-label="Submit"
                                   class="rounded-full p-1.5 text-gray-700 transition-colors hover:bg-gray-100">
                                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                       stroke-width="1.5" stroke="currentColor" class="size-4">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                       </path>
                                   </svg>
                               </button>
                           </span>
                       </div>
                   </label>
               </div>
               <div>
                   <div class="flex gap-4 justify-end items-end mt-2">
                       <div>
                           <select wire:model.live="operatorFilter"
                               class="w-full border-gray-300 px-2 py-2 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                               <option value="">All Operators</option>
                               <option value="GP">GP</option>
                               <option value="Robi">Robi</option>
                               <option value="Airtel">Airtel</option>
                               <option value="Banglalink">Banglalink</option>
                               <option value="Teletalk">Teletalk</option>
                           </select>
                       </div>
                       <div>
                           <select wire:model.live="statusFilter"
                               class="w-full border-gray-300 px-2 py-2 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                               <option value="">All Status</option>
                               <option value="active">Active</option>
                               <option value="inactive">Inactive</option>
                           </select>
                       </div>
                       <div class="group">
                           <button wire:click="openAddModal"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                               Add SIM
                           </button>
                       </div>
                   </div>
               </div>
           </div>

           <div class="overflow-x-auto rounded border border-gray-300 shadow-sm mx-4">

               <!-- SIM Cards Table -->
               <div class="overflow-x-auto">
                   <table class="min-w-full divide-y divide-gray-200">
                       <thead class="bg-gray-50">
                           <tr>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Device</th>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Slot</th>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Mobile Number</th>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Operator</th>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Active Services</th>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Status</th>
                               <th
                                   class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                   Actions</th>
                           </tr>
                       </thead>
                       <tbody class="bg-white divide-y divide-gray-200">
                        @if ($simCards->count() >0)
                            
                
                           @foreach ($simCards as $sim)
                               <tr>
                                   <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                       {{ $sim->device->device_name ?? 'N/A' }}<br>
                                        <span class="text-xs text-gray-500">Model: {{ $sim->device->device_model}}</span><br>
                                        <span class="text-xs text-gray-500">UID: {{ $sim->device->device_uid}}</span>
                                   </td>
                                   <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                       SIM {{ $sim->slot_number == 0 ? '1' : '2' }}
                                   </td>
                                   <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                       {{ $sim->mobile_number }}
                                   </td>
                                   <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                       {{ $sim->operator }}
                                   </td>
                                   <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                       <a href="{{ route('admin.sim-cards.details', $sim->id) }}"
                                           class="text-blue-600 hover:text-blue-900">
                                           {{ $sim->active_services_count }} services
                                       </a>
                                   </td>
                                   <td class="px-6 py-4 whitespace-nowrap">
                                       <button wire:click="toggleStatus({{ $sim->id }})"
                                           class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent {{ $sim->is_active ? 'bg-green-600' : 'bg-gray-200' }} transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2"
                                           role="switch" aria-checked="{{ $sim->is_active ? 'true' : 'false' }}">
                                           <span
                                               class="translate-x-0 inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $sim->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                       </button>
                                   </td>
                                   <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                       <button wire:click="openEditModal({{ $sim->id }})"
                                           class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                       <button wire:click="deleteSim({{ $sim->id }})"
                                           onclick="return confirm('Are you sure?')"
                                           class="text-red-600 hover:text-red-900">Delete</button>
                                   </td>
                               </tr>
                           @endforeach
                           @else
                            <tr>
                                <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    No SIM cards found.
                                </td>
                            </tr>
                           @endif
                       </tbody>
                   </table>
               </div>

               <!-- Pagination -->
               <div class="mt-6">
                   {{ $simCards->links() }}
               </div>
           </div>


           {{-- =========================== Content End Here ============================ --}}
       </div>

       <!-- Add/Edit Modal -->
       <div x-cloak x-data="{ showAddModal: @entangle('showAddModal'), showEditModal: @entangle('showEditModal') }" x-show="showAddModal || showEditModal" x-transition
           class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4" role="dialog" aria-modal="true"
           aria-labelledby="modalTitle">
           <div class="w-full md:w-xl rounded-lg bg-white p-6 shadow-lg">
               <div class="flex items-start justify-between">
                   <h2 id="modalTitle" class="text-xl font-bold text-gray-900 sm:text-2xl">
                       {{ $editingSim ? 'Edit SIM' : 'Add New SIM' }}</h2>

                   <button @click="showAddModal = false; showEditModal = false;" type="button"
                       class="cursor-pointer -me-4 -mt-4 rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-50 hover:text-gray-600 focus:outline-none"
                       aria-label="Close">
                       <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                           stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M6 18L18 6M6 6l12 12"></path>
                       </svg>
                   </button>
               </div>

               <div class="mt-4 w-full">
                   <form wire:submit.prevent="saveSim">
                       <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                           <div class="sm:flex sm:items-start">
                               <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                   <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                       {{ $editingSim ? 'Edit SIM' : 'Add New SIM' }}
                                   </h3>
                                   <div class="mt-4 space-y-4">
                                       <div>
                                           <label for="device_id"
                                               class="block text-sm font-medium text-gray-700">Device</label>
                                           <select wire:model="device_id" id="device_id"
                                               class="mt-1 px-2 py-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                               <option value="">Select Device</option>
                                               @foreach ($devices as $device)
                                                   <option value="{{ $device->id }}">{{ $device->device_name }}
                                                   </option>
                                               @endforeach
                                           </select>
                                           @error('device_id')
                                               <span class="text-red-500 text-sm">{{ $message }}</span>
                                           @enderror
                                       </div>
                                       <div>
                                           <label for="slot_number"
                                               class="block text-sm font-medium text-gray-700">SIM Slot</label>
                                           <select wire:model="slot_number" id="slot_number"
                                               class="mt-1 px-2 py-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                               <option>Select Slot</option>
                                               <option value="0">SIM 1</option>
                                               <option value="1">SIM 2</option>
                                           </select>
                                           @error('slot_number')
                                               <span class="text-red-500 text-sm">{{ $message }}</span>
                                           @enderror
                                       </div>
                                       <div>
                                           <label for="mobile_number"
                                               class="block text-sm font-medium text-gray-700">Mobile Number</label>
                                           <input wire:model="mobile_number" type="text" id="mobile_number"
                                               class="mt-1 px-2 py-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                           @error('mobile_number')
                                               <span class="text-red-500 text-sm">{{ $message }}</span>
                                           @enderror
                                       </div>
                                       <div>
                                           <label for="operator"
                                               class="block text-sm font-medium text-gray-700">Operator</label>
                                           <select wire:model="operator" id="operator"
                                               class="mt-1 px-2 py-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                               <option>Select Operator</option>
                                               <option value="GP">GP</option>
                                               <option value="Robi">Robi</option>
                                               <option value="Airtel">Airtel</option>
                                               <option value="Banglalink">Banglalink</option>
                                               <option value="Teletalk">Teletalk</option>
                                           </select>
                                           @error('operator')
                                               <span class="text-red-500 text-sm">{{ $message }}</span>
                                           @enderror
                                       </div>
                                       <div class="flex items-center">
                                           <input wire:model="is_active" type="checkbox" id="is_active"
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                           <label for="is_active"
                                               class="ml-2 block text-sm text-gray-900">Active</label>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                           <button type="submit"
                               class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                               {{ $editingSim ? 'Update' : 'Add' }}
                           </button>
                           <button type="button" @click="showAddModal = false; showEditModal = false"
                               class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                               Cancel
                           </button>
                       </div>
                   </form>
               </div>
           </div>
       </div>

   </div>
   {{-- =========================== Page Layout End Here ============================ --}}
