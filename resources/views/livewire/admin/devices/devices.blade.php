{{-- ======================== Page Layout Start From Here ======================== --}}
<div x-data x-init="$store.pageName = { name: 'Device Registration', slug: 'devices' }">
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
            {{-- Search Bar --}}
            <div class="mb-6">
                <label for="Search">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce="search" id="Search"
                            placeholder="Search by Device Name, UID, or IP Address"
                            class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">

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

            {{-- Devices Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-gray-600">
                    <thead class="border-b border-gray-300 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Device Name</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Device UID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Model/Brand</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Version</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">IP Address</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Status</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Online</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-900">Last Seen</th>
                            <th class="px-4 py-3 text-center font-semibold text-gray-900">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($devices as $device)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $device->device_name }}</td>
                                <td class="px-4 py-3 text-xs font-mono text-gray-600">
                                    {{ Str::limit($device->device_uid, 20, '...') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm">{{ $device->device_brand }} {{ $device->device_model }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-xs">
                                        <div>OS: {{ $device->os_version }}</div>
                                        <div>App: {{ $device->app_version }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs font-mono">{{ $device->last_ip ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold {{ $selectedDevice == 'pending' ? 'bg-yellow-100 text-yellow-800' : ($device->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($device->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($device->is_online)
                                        <span class="inline-flex items-center gap-1">
                                            <span
                                                class="size-2 rounded-full {{ $device->is_online ? 'bg-green-500' : 'bg-gray-500' }}"></span>
                                            <span class="text-xs font-medium">Online</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1">
                                            <span class="size-2 rounded-full bg-secondary"></span>
                                            <span class="text-xs font-medium">Offline</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($device->last_seen_at)
                                        {{ $device->last_seen_at->diffForHumans() }}
                                    @else
                                        Never
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button wire:click="viewDevice({{ $device->id }})"
                                        class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                        View
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                    No devices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ======================== Detail Modal Start From Here ======================== --}}
    @if ($showDetailModal && $selectedDevice)
        <div x-cloak x-data="{ showDetailModal: @entangle('showDetailModal') }" x-show="showDetailModal" x-transition
            class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4" role="dialog" aria-modal="true"
            aria-labelledby="modalTitle">
            <div class="w-full md:w-md  rounded-lg bg-white p-6 shadow-lg">
                <div class="flex items-start justify-between">
                    <h2 id="modalTitle" class="text-xl font-bold text-gray-900 sm:text-2xl">Device Details</h2>

                    <button wire:click="showDetailModal=false" type="button"
                        class="cursor-pointer -me-4 -mt-4 rounded-full p-2 text-gray-400 transition-colors hover:bg-gray-50 hover:text-gray-600 focus:outline-none"
                        aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="px-6 py-4 max-h-96 overflow-y-auto">
                    <div class="space-y-4">
                        {{-- Status Badge --}}
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-600">Status:</span>
                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $selectedDevice == 'pending' ? 'bg-yellow-100 text-yellow-800' : ($selectedDevice->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($selectedDevice->status) }}
                            </span>
                        </div>

                        {{-- Device Info --}}
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Device Name:</span>
                                <p class="font-medium text-gray-900">{{ $selectedDevice->device_name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Device UID:</span>
                                <p class="font-mono text-xs text-gray-900">{{ $selectedDevice->device_uid }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Brand:</span>
                                <p class="font-medium text-gray-900">{{ $selectedDevice->device_brand }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Model:</span>
                                <p class="font-medium text-gray-900">{{ $selectedDevice->device_model }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">OS Version:</span>
                                <p class="font-medium text-gray-900">{{ $selectedDevice->os_version }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">App Version:</span>
                                <p class="font-medium text-gray-900">{{ $selectedDevice->app_version }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Last IP:</span>
                                <p class="font-mono text-sm text-gray-900">{{ $selectedDevice->last_ip ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Online Status:</span>
                                <p class="font-medium text-gray-900">
                                    {{ $selectedDevice->is_online ? '🟢 Online' : '🔴 Offline' }}
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-600">Last Seen:</span>
                                <p class="font-medium text-gray-900">
                                    {{ $selectedDevice->last_seen_at ? $selectedDevice->last_seen_at->format('M d, Y H:i') : 'Never' }}
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-600">Requested At:</span>
                                <p class="font-medium text-gray-900">
                                    {{ $selectedDevice->created_at->format('M d, Y H:i') }}
                                </p>
                            </div>

                            @if ($selectedDevice->approved_at)
                                <div>
                                    <span class="text-gray-600">Approved At:</span>
                                    <p class="font-medium text-green-600">
                                        {{ $selectedDevice->approved_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                            @endif

                            @if ($selectedDevice->rejected_at)
                                <div>
                                    <span class="text-gray-600">Rejected At:</span>
                                    <p class="font-medium text-red-600">
                                        {{ $selectedDevice->rejected_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                            @endif

                            @if ($selectedDevice->blocked_at)
                                <div>
                                    <span class="text-gray-600">Blocked At:</span>
                                    <p class="font-medium text-red-700">
                                        {{ $selectedDevice->blocked_at->format('M d, Y H:i') }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200">
                    <button wire:click="showDetailModal=false" type="button"
                        class="px-4 py-2 text-sm font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Close
                    </button>

                    {{-- Action Buttons --}}
                    @if ($selectedDevice->isPending())
                        <button wire:click="approveDevice({{ $selectedDevice->id }})" wire:loading.attr="disabled"
                            {{ $approvalInProgress ? 'disabled' : '' }}
                            class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 disabled:bg-gray-400">
                            <span wire:loading.remove>✅ Approve</span>
                            <span wire:loading wire:target="approveDevice">
                                <svg class="animate-spin h-4 w-4 inline" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Approving...
                            </span>
                        </button>

                        <button wire:click="rejectDevice({{ $selectedDevice->id }})" wire:loading.attr="disabled"
                            {{ $approvalInProgress ? 'disabled' : '' }}
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 disabled:bg-gray-400">
                            <span wire:loading.remove>❌ Reject</span>
                            <span wire:loading wire:target="rejectDevice">
                                <svg class="animate-spin h-4 w-4 inline" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Rejecting...
                            </span>
                        </button>
                    @endif

                    @if ($selectedDevice->isActive())
                        <button wire:click="sendCommandToDevice({{ $selectedDevice->id }}, 'check_balance')" wire:loading.attr="disabled"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:bg-gray-400">
                            Send Check Balance Command
                        </button>
                        <button wire:click="pushTransactionToDevice({{ $selectedDevice->id }}, 'recharge', '01700000000', 50)" wire:loading.attr="disabled"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 disabled:bg-gray-400">
                            Push Recharge Transaction
                        </button>
                        <button wire:click="blockDevice({{ $selectedDevice->id }})" wire:loading.attr="disabled"
                            {{ $approvalInProgress ? 'disabled' : '' }}
                            class="px-4 py-2 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 disabled:bg-gray-400">
                            <span wire:loading.remove>🚫 Block</span>
                            <span wire:loading wire:target="blockDevice">
                                <svg class="animate-spin h-4 w-4 inline" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Blocking...
                            </span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
