<div x-data x-init="$store.pageName = { name: 'POS', slug: 'pos' }">
    <div class="flex flex-wrap justify-between gap-6">
        <div>
            <h1 class="text-gray-500 text-lg font-bold" x-cloak x-text="$store.pageName?.name ?? ''"></h1>
            <p class="text-sm text-gray-600 mt-1">Fast transaction entry and live queue management.</p>
        </div>

        <nav>
            <ol class="flex items-center gap-1.5">
                <li>
                    <a class="inline-flex items-center gap-1.5 text-sm text-gray-500" href="{{ route('admin.dashboard') }}">
                        Dashboard
                        <svg class="stroke-current" width="17" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </li>
                <li class="text-sm text-gray-800">POS</li>
            </ol>
        </nav>
    </div>

    <div class="flex-1 w-full bg-white rounded-lg min-h-[80vh] mt-4">
        <div class="px-4 py-4 space-y-6">

            @if (session()->has('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Transaction POS</h2>
                    <p class="text-sm text-gray-600">Left side queue, right side quick service input.</p>
                </div>

                <div class="flex gap-2">
                    <button wire:click="resetForm" type="button" class="rounded border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 cursor-pointer">
                        Clear Form
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold uppercase text-gray-500">Pending</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['pending'] }}</div>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold uppercase text-gray-500">Processing</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['processing'] }}</div>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold uppercase text-gray-500">Success</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['success'] }}</div>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                    <div class="text-xs font-semibold uppercase text-gray-500">Failed</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['failed'] }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
                <!-- Left: Queue -->
                <div class="xl:col-span-7 space-y-4">
                    <div class="rounded-lg border border-gray-200">
                        <div class="border-b border-gray-200 px-4 py-4">
                            <div class="flex flex-wrap items-end gap-4">
                                <div class="flex-1 min-w-[220px]">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Search Queue</label>
                                    <input
                                        wire:model.live.debounce.300ms="search"
                                        type="text"
                                        placeholder="Transaction ID, phone, account..."
                                        class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm"
                                    >
                                </div>

                                <div class="min-w-[180px]">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                    <select wire:model.live="categoryId" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                                        <option value="">All Categories</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="min-w-[180px]">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                                    <select wire:model.live="serviceTypeId" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                                        <option value="">All Types</option>
                                        @foreach ($serviceTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr class="*:px-4 *:py-3 *:text-left *:text-xs *:font-medium *:uppercase *:tracking-wider *:text-gray-500">
                                        <th>Transaction</th>
                                        <th>Service</th>
                                        <th>Party</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @forelse ($queue as $transaction)
                                        <tr class="hover:bg-gray-50 align-top">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="font-semibold text-gray-900">{{ $transaction->transaction_id }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $transaction->created_at?->format('d-m-Y H:i') }}
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="font-medium text-gray-900">{{ $transaction->service?->name ?? 'N/A' }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $transaction->category?->name ?? 'N/A' }}
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                                <div>{{ $transaction->sender_phone ?? $transaction->receiver_phone ?? 'N/A' }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $transaction->senderCustomer?->name ?? $transaction->receiverCustomer?->name ?? 'No linked customer' }}
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                                <div class="font-medium">{{ number_format((float) $transaction->amount, 2) }}</div>
                                                <div class="text-xs text-gray-500">
                                                    Fee: {{ number_format((float) ($transaction->fee_amount ?? 0), 2) }}
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->statusBadgeClass($transaction->status) }}">
                                                    {{ str($transaction->status)->headline() }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">No queue transactions found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="p-4">
                            {{ $queue->links() }}
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="flex flex-wrap gap-2">
                            @foreach (['Request', 'Confirmed', 'Processing', 'Manual Action', 'Success'] as $step)
                                <div class="rounded-full bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700">
                                    {{ $step }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: POS Form -->
                <div class="xl:col-span-5 space-y-4">
                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">New Transaction</h3>
                            <p class="text-sm text-gray-600">Quick service selection and POS entry.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Service</label>
                            <select wire:model.live="serviceId" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                                <option value="">Select Service</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sender Phone</label>
                                <input wire:model="senderPhone" type="text" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm" placeholder="01XXXXXXXXX">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Receiver Phone</label>
                                <input wire:model="receiverPhone" type="text" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm" placeholder="01XXXXXXXXX">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sender Account</label>
                                <input wire:model="senderAccountNumber" type="text" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Receiver Account</label>
                                <input wire:model="receiverAccountNumber" type="text" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                                <input wire:model.live="amount" type="number" step="0.01" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fee</label>
                                <input wire:model.live="feeAmount" type="number" step="0.01" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Collectable</label>
                                <input wire:model.live="collectableAmount" type="number" step="0.01" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                            <textarea wire:model="note" rows="3" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm resize-none"></textarea>
                        </div>

                        <div class="rounded-lg bg-gray-50 border border-gray-200 p-4 text-sm">
                            <div class="text-xs font-semibold uppercase text-gray-500">Selected Service Summary</div>
                            <div class="mt-3 space-y-1 text-gray-700">
                                <div><span class="font-medium">Category:</span> {{ $selectedCategoryName ?: 'N/A' }}</div>
                                <div><span class="font-medium">Type:</span> {{ $selectedTypeName ?: 'N/A' }}</div>
                                <div><span class="font-medium">Service:</span> {{ $selectedServiceName ?: 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button
                                wire:click="submitTransaction"
                                type="button"
                                class="block flex-1 rounded-lg border border-indigo-600 bg-indigo-600 px-5 py-3 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer"
                            >
                                Submit Transaction
                            </button>

                            <button
                                wire:click="resetForm"
                                type="button"
                                class="block rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer"
                            >
                                Clear
                            </button>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <div class="text-sm font-semibold text-gray-900">Manual Action</div>
                        <p class="text-xs text-gray-500 mt-1">Quick reply area for USSD/manual flow.</p>

                        <div class="mt-3 rounded-lg border border-orange-200 bg-orange-50 p-3 text-sm text-orange-900">
                            Last prompt: Reply with option number or * for next page.
                        </div>

                        <div class="mt-3 flex gap-2">
                            <input type="text" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm" placeholder="Example: * or 29">
                            <button type="button" class="rounded border border-orange-600 bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700">
                                Send
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        @foreach (['Messages', 'Offers', 'History', 'Cashout Queue'] as $item)
                            <button type="button" class="rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                {{ $item }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>