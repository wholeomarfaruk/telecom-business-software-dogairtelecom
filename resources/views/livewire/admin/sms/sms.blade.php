<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">SMS Management</h1>
                </div>

                <!-- Filters -->
                <div class="mb-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search SMS UID, transaction, numbers, message..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <select wire:model.live="smsTypeFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Types</option>
                            <option value="incoming">Incoming</option>
                            <option value="outgoing">Outgoing</option>
                            <option value="system">System</option>
                        </select>
                    </div>
                    <div>
                        <select wire:model.live="statusFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="received">Received</option>
                            <option value="sent">Sent</option>
                            <option value="failed">Failed</option>
                            <option value="parsed">Parsed</option>
                            <option value="ignored">Ignored</option>
                        </select>
                    </div>
                    <div>
                        <select wire:model.live="deviceFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Devices</option>
                            @foreach($devices as $device)
                            <option value="{{ $device->id }}">{{ $device->device_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select wire:model.live="simFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All SIMs</option>
                            @foreach($simCards as $sim)
                            <option value="{{ $sim->id }}">{{ $sim->mobile_number }} ({{ $sim->operator }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select wire:model.live="serviceFilter" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Services</option>
                            @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <input wire:model.live="dateFrom" type="date" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <input wire:model.live="dateTo" type="date" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- SMS Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SMS UID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">From/To</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device/SIM</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Received At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($smsRecords as $sms)
                            <tr class="{{ $sms->is_matched ? 'bg-green-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $sms->sms_uid }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($sms->sms_type === 'incoming') bg-blue-100 text-blue-800
                                        @elseif($sms->sms_type === 'outgoing') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($sms->sms_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>From: {{ $sms->from_number }}</div>
                                    <div>To: {{ $sms->receiver_number }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                    {{ Str::limit($sms->msg, 50) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($sms->message_status === 'received') bg-green-100 text-green-800
                                        @elseif($sms->message_status === 'sent') bg-blue-100 text-blue-800
                                        @elseif($sms->message_status === 'failed') bg-red-100 text-red-800
                                        @elseif($sms->message_status === 'parsed') bg-purple-100 text-purple-800
                                        @elseif($sms->message_status === 'ignored') bg-gray-100 text-gray-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($sms->message_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>{{ $sms->device?->device_name ?? 'N/A' }}</div>
                                    <div>{{ $sms->simCard?->mobile_number ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $sms->received_at?->format('M d, H:i') ?? $sms->created_at->format('M d, H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button wire:click="openDetailsModal({{ $sms->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">View</button>
                                    @if(!$sms->is_read)
                                    <button wire:click="markAsRead({{ $sms->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Mark Read</button>
                                    @endif
                                    @if(!$sms->is_matched)
                                    <button wire:click="markAsMatched({{ $sms->id }})" class="text-green-600 hover:text-green-900 mr-3">Mark Matched</button>
                                    @endif
                                    @if($sms->message_status !== 'ignored')
                                    <button wire:click="markAsIgnored({{ $sms->id }})" class="text-red-600 hover:text-red-900">Ignore</button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $smsRecords->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Details Modal -->
    <div x-show="showDetailsModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="showDetailsModal" @click="showDetailsModal = false" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showDetailsModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                SMS Details - {{ $selectedSms?->sms_uid }}
                            </h3>
                            @if($selectedSms)
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-semibold">Basic Info</h4>
                                    <p><strong>Type:</strong> {{ ucfirst($selectedSms->sms_type) }}</p>
                                    <p><strong>Status:</strong> {{ ucfirst($selectedSms->message_status) }}</p>
                                    <p><strong>From:</strong> {{ $selectedSms->from_number }}</p>
                                    <p><strong>To:</strong> {{ $selectedSms->receiver_number }}</p>
                                    <p><strong>Received At:</strong> {{ $selectedSms->received_at?->format('M d, Y H:i:s') ?? 'N/A' }}</p>
                                    <p><strong>Read:</strong> {{ $selectedSms->is_read ? 'Yes' : 'No' }}</p>
                                    <p><strong>Matched:</strong> {{ $selectedSms->is_matched ? 'Yes' : 'No' }}</p>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Relations</h4>
                                    <p><strong>Device:</strong> {{ $selectedSms->device?->device_name ?? 'N/A' }}</p>
                                    <p><strong>SIM:</strong> {{ $selectedSms->simCard?->mobile_number ?? 'N/A' }}</p>
                                    <p><strong>Service:</strong> {{ $selectedSms->service?->name ?? 'N/A' }}</p>
                                    <p><strong>Transaction ID:</strong> {{ $selectedSms->transaction_id ?? 'N/A' }}</p>
                                    <p><strong>Provider Message ID:</strong> {{ $selectedSms->provider_message_id ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h4 class="font-semibold">Message</h4>
                                <div class="bg-gray-100 p-4 rounded-md whitespace-pre-wrap">
                                    {{ $selectedSms->msg }}
                                </div>
                            </div>
                            @if($selectedSms->parsed_data)
                            <div class="mt-4">
                                <h4 class="font-semibold">Parsed Data</h4>
                                <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto">{{ json_encode($selectedSms->parsed_data, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            @endif
                            @if($selectedSms->raw_payload)
                            <div class="mt-4">
                                <h4 class="font-semibold">Raw Payload</h4>
                                <pre class="bg-gray-100 p-4 rounded-md overflow-x-auto">{{ json_encode($selectedSms->raw_payload, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            @endif
                            @if($selectedSms->notes)
                            <div class="mt-4">
                                <h4 class="font-semibold">Notes</h4>
                                <p>{{ $selectedSms->notes }}</p>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="showDetailsModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>