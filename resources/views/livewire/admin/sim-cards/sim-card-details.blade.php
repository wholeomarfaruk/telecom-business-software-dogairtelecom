<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">SIM Details</h1>
                        <p class="text-gray-600">{{ $simCard->device->device_name ?? 'N/A' }} - SIM {{ $simCard->slot_number == 0 ? '1' : '2' }} - {{ $simCard->mobile_number }}</p>
                    </div>
                    <a href="{{ route('admin.sim-cards') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                        Back to SIM List
                    </a>
                </div>

                <div class="mb-6">
                    <button wire:click="$set('showBulkAssign', true)" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                        Bulk Assign Services
                    </button>
                </div>

                <!-- Services by Category -->
                @foreach($categories as $category)
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ $category->name }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($category->services as $service)
                        <div class="bg-gray-50 p-4 rounded-lg border">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-medium text-gray-900">{{ $service->name }}</h3>
                               
                            </div>
                            <div class="flex items-center mb-2">
                                <input wire:model.live="selectedServices.{{ $service->id }}" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">Assign to SIM</label>
                            </div>

                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Bulk Assign Modal -->

        <div x-cloak x-data="{ showBulkAssign: @entangle('showBulkAssign') }" x-show="showBulkAssign" x-transition
           class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4" role="dialog" aria-modal="true"
           aria-labelledby="modalTitle">
           <div class="w-full md:w-xl rounded-lg bg-white p-6 shadow-lg">
               <div class="flex items-start justify-between">
                   <h2 id="modalTitle" class="text-xl font-bold text-gray-900 sm:text-2xl">  Bulk Assign Services</h2>

                   <button @click="showBulkAssign = false;" type="button"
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
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Bulk Assign Services
                            </h3>
                            <div class="mt-4">
                                @foreach($categories as $category)
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-900">{{ $category->name }}</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2 mt-2">
                                        @foreach($category->services as $service)
                                        <div class="flex items-center">
                                            <input wire:model="selectedServices.{{ $service->id }}" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label class="ml-2 block text-sm text-gray-900">{{ $service->name }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="bulkAssign" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Assign Selected Services
                    </button>
                    <button type="button" @click="showBulkAssign = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
               </div>
           </div>
       </div>
   
    @if (session()->has('message'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-md shadow-lg">
            {{ session('message') }}
        </div>
    @endif
</div>