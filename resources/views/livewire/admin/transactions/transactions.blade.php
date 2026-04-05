<div x-data x-init="$store.pageName = { name: 'Transactions', slug: 'transactions' }">
    <div class="flex flex-wrap justify-between gap-6">
        <h1 class="text-gray-500 text-lg font-bold" x-cloak x-text="$store.pageName?.name ?? ''"></h1>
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
                <li class="text-sm text-gray-800" x-text="$store.pageName?.name ?? ''"></li>
            </ol>
        </nav>
    </div>

    <div class="flex-1 w-full bg-white rounded-lg min-h-[80vh]">
        <div class="px-4 py-4 space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900">Transaction Management</h2>
                    <p class="text-sm text-gray-600">Track requests, attempts, manual actions, linked SMS, and movement history.</p>
                </div>
                @if (auth()->user()?->can('transaction.create') || auth()->user()?->hasRole('superadmin') || auth()->user()?->hasRole('admin'))
                    <button wire:click="openCreateModal" type="button" class="rounded border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 cursor-pointer">
                        Create Transaction
                    </button>
                @endif
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="xl:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Transaction ID, sender, receiver, amount, service..." class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select wire:model.live="categoryFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select wire:model.live="serviceTypeFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                        <option value="">All Types</option>
                        @foreach ($serviceTypes as $serviceType)
                            <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Service</label>
                    <select wire:model.live="serviceFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                        <option value="">All Services</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select wire:model.live="statusFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                        <option value="">All Status</option>
                        @foreach ($statusOptions as $statusOption)
                            <option value="{{ $statusOption }}">{{ str($statusOption)->headline() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                    <select wire:model.live="paymentStatusFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                        <option value="">All Payment Status</option>
                        @foreach ($paymentStatusOptions as $paymentStatusOption)
                            <option value="{{ $paymentStatusOption }}">{{ str($paymentStatusOption)->headline() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Flow Status</label>
                    <select wire:model.live="flowStatusFilter" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                        <option value="">All Flow Status</option>
                        @foreach ($flowStatusOptions as $flowStatusOption)
                            <option value="{{ $flowStatusOption }}">{{ str($flowStatusOption)->headline() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                    <input wire:model.live="dateFrom" type="date" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                    <input wire:model.live="dateTo" type="date" class="w-full rounded border-gray-300 px-4 py-2 shadow-sm sm:text-sm">
                </div>
            </div>

            <div class="overflow-x-auto rounded border border-gray-300 shadow-sm">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="*:px-4 *:py-3 *:text-left *:text-xs *:font-medium *:uppercase *:tracking-wider *:text-gray-500">
                            <th>Transaction</th>
                            <th>Service</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>Amounts</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th>Balance</th>
                            <th>Created</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($transactions as $transaction)
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="space-y-1">
                                        <div class="font-semibold text-gray-900">{{ $transaction->transaction_id }}</div>
                                        <div class="text-xs text-gray-500">#{{ $transaction->id }} - {{ str($transaction->type)->headline() }}</div>
                                        @if ($transaction->pending_manual_actions_count > 0)
                                            <span class="inline-flex rounded-full bg-orange-100 px-2.5 py-1 text-xs font-semibold text-orange-800">
                                                {{ $transaction->pending_manual_actions_count }} pending manual
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">{{ $transaction->service?->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->category?->name ?? 'N/A' }} / {{ $transaction->serviceType?->name ?? 'N/A' }}</div>
                                    @if ($transaction->service_code)
                                        <div class="text-xs text-gray-500">Code: {{ $transaction->service_code }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    <div>{{ $transaction->senderCustomer?->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->sender_phone ?? $transaction->sender_account_number ?? 'No sender info' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    <div>{{ $transaction->receiverCustomer?->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->receiver_phone ?? $transaction->receiver_account_number ?? 'No receiver info' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    <div>Amount: {{ number_format((float) $transaction->amount, 2) }}</div>
                                    <div class="text-xs text-gray-500">Fee: {{ number_format((float) ($transaction->fee_amount ?? 0), 2) }}</div>
                                    <div class="text-xs text-gray-500">Collectable: {{ number_format((float) ($transaction->collectable_amount ?? 0), 2) }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    @if ($transaction->commission_amount)
                                        <div>{{ number_format((float) $transaction->commission_amount, 2) }}</div>
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->statusBadgeClass($transaction->commission_status === 'received' ? 'success' : 'pending') }}">
                                            {{ str($transaction->commission_status)->headline() }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">N/A</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="space-y-1">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->statusBadgeClass($transaction->status) }}">
                                            {{ str($transaction->status)->headline() }}
                                        </span>
                                        <div>
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->paymentBadgeClass($transaction->payment_status) }}">
                                                {{ str($transaction->payment_status)->headline() }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->flowBadgeClass($transaction->flow_status) }}">
                                                {{ str($transaction->flow_status)->headline() }}
                                            </span>
                                        </div>
                                        <div class="text-xs text-gray-500">Attempt #{{ $transaction->current_attempt_no }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    <div>{{ $transaction->before_balance !== null ? number_format((float) $transaction->before_balance, 2) : 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->after_balance !== null ? number_format((float) $transaction->after_balance, 2) : 'N/A' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                    <div>{{ $transaction->requested_at?->format('d-m-Y H:i') ?? $transaction->created_at?->format('d-m-Y H:i') }}</div>
                                    <div class="text-xs text-gray-500">{{ $transaction->platform ?? 'admin' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="inline-flex">
                                        <button wire:click="openDetailModal({{ $transaction->id }}, 'summary')" class="rounded-l-sm border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">View</button>
                                        @if (auth()->user()?->can('transaction.edit') || auth()->user()?->hasRole('superadmin') || auth()->user()?->hasRole('admin'))
                                            <button wire:click="openEditModal({{ $transaction->id }})" class="-ml-px border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">Edit</button>
                                            <button wire:click="openDetailModal({{ $transaction->id }}, 'attempts')" class="-ml-px border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">Attempts</button>
                                            <button wire:click="openDetailModal({{ $transaction->id }}, 'movements')" class="-ml-px border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">Timeline</button>
                                            <button wire:click="openDetailModal({{ $transaction->id }}, 'manual-actions')" class="-ml-px border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">Manual</button>
                                        @endif
                                        @if (auth()->user()?->can('transaction.delete') || auth()->user()?->hasRole('superadmin') || auth()->user()?->hasRole('admin'))
                                            <button
                                                x-data
                                                @click="Swal.fire({title:'Delete transaction?',text:'This transaction and its related attempts, messages, and movements will be permanently deleted.',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Delete'}).then((result)=>{if(result.isConfirmed){$wire.deleteTransaction({{ $transaction->id }})}})"
                                                class="-ml-px rounded-r-sm border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 cursor-pointer">
                                                Delete
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-gray-500">No transactions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $transactions->links() }}</div>
        </div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showTransactionModal') }" x-show="modalOpen" x-transition class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="w-full max-w-6xl rounded-lg bg-white p-6 shadow-lg my-4">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">{{ $editingTransactionId ? 'Edit Transaction' : 'Create Transaction' }}</h2>
                    <p class="mt-1 text-sm text-gray-600">Follow the same transaction record from request through attempts, manual actions, and final outcome.</p>
                </div>
                <button wire:click="closeTransactionModal" type="button" class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form wire:submit.prevent="saveTransaction" class="space-y-6 mt-6">
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Transaction ID</label>
                        <input wire:model="transactionCode" type="text" placeholder="Auto generated if blank" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        @error('transactionCode') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Type</label>
                        <select wire:model="transactionType" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                            @foreach ($transactionTypeOptions as $transactionTypeOption)
                                <option value="{{ $transactionTypeOption }}">{{ str($transactionTypeOption)->headline() }}</option>
                            @endforeach
                        </select>
                        @error('transactionType') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Subtype</label>
                        <input wire:model="transactionSubtype" type="text" placeholder="Optional subtype" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                        @error('transactionSubtype') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Parent Transaction</label>
                        <select wire:model="parentTransactionId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                            <option value="">No Parent</option>
                            @foreach ($parentTransactions as $parentTransaction)
                                <option value="{{ $parentTransaction->id }}">{{ $parentTransaction->transaction_id }} ({{ str($parentTransaction->status)->headline() }})</option>
                            @endforeach
                        </select>
                        @error('parentTransactionId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 uppercase">Service Routing</h3>
                            <p class="text-xs text-gray-500">Category -> Type -> Service</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Category</label>
                            <select wire:model.live="categoryId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('categoryId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Type</label>
                            <select wire:model.live="serviceTypeId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                <option value="">Select Type</option>
                                @foreach ($availableServiceTypes as $serviceType)
                                    <option value="{{ $serviceType->id }}">{{ $serviceType->name }}</option>
                                @endforeach
                            </select>
                            @error('serviceTypeId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Service</label>
                            <select wire:model.live="serviceId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                <option value="">Select Service</option>
                                @foreach ($availableServices as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                            @error('serviceId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Device</label>
                                <select wire:model="deviceId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    <option value="">Select Device</option>
                                    @foreach ($devices as $device)
                                        <option value="{{ $device->id }}">{{ $device->device_name ?? 'Device #'.$device->id }}</option>
                                    @endforeach
                                </select>
                                @error('deviceId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">SIM Card</label>
                                <select wire:model="simCardId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    <option value="">Select SIM</option>
                                    @foreach ($simCards as $simCard)
                                        <option value="{{ $simCard->id }}">{{ $simCard->mobile_number }} ({{ $simCard->operator }})</option>
                                    @endforeach
                                </select>
                                @error('simCardId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 uppercase">Sender Information</h3>
                            <p class="text-xs text-gray-500">Customer, account, and notify contacts.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Sender Customer</label>
                            <select wire:model="senderCustomerId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                <option value="">No customer linked</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                @endforeach
                            </select>
                            @error('senderCustomerId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Sender Account Number</label>
                            <input wire:model="senderAccountNumber" type="text" placeholder="Account / wallet / meter" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                            @error('senderAccountNumber') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Sender Phone</label>
                                <input wire:model="senderPhone" type="text" placeholder="Primary phone" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('senderPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Notify Phone</label>
                                <input wire:model="senderNotifyPhone" type="text" placeholder="Optional notify phone" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('senderNotifyPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="pt-2 border-t border-gray-200">
                            <h3 class="text-sm font-semibold text-gray-900 uppercase">Receiver Information</h3>
                            <p class="text-xs text-gray-500">Customer, account, and destination contacts.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Receiver Customer</label>
                            <select wire:model="receiverCustomerId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                <option value="">No customer linked</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                                @endforeach
                            </select>
                            @error('receiverCustomerId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Receiver Account Number</label>
                            <input wire:model="receiverAccountNumber" type="text" placeholder="Destination account / wallet" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                            @error('receiverAccountNumber') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Receiver Phone</label>
                                <input wire:model="receiverPhone" type="text" placeholder="Destination phone" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('receiverPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Notify Phone</label>
                                <input wire:model="receiverNotifyPhone" type="text" placeholder="Optional notify phone" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('receiverNotifyPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 uppercase">Financials & Flow</h3>
                            <p class="text-xs text-gray-500">Store the final fee, collectable, commission, and balance snapshot.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Amount</label>
                                <input wire:model.live="amount" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('amount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Service Code</label>
                                <input wire:model="serviceCode" type="text" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('serviceCode') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Fee Type</label>
                                <select wire:model.live="feeType" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    <option value="">No Fee Type</option>
                                    @foreach ($feeTypeOptions as $feeTypeOption)
                                        <option value="{{ $feeTypeOption }}">{{ str($feeTypeOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('feeType') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Fee Mode</label>
                                <select wire:model.live="feeMode" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    @foreach ($feeModeOptions as $feeModeOption)
                                        <option value="{{ $feeModeOption }}">{{ str($feeModeOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('feeMode') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Fee Rate</label>
                                <input wire:model.live="feeRate" type="number" step="0.0001" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('feeRate') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Base Fee Amount</label>
                                <input wire:model.live="baseFeeAmount" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('baseFeeAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Final Fee</label>
                                <input wire:model.live="feeAmount" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('feeAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Collectable</label>
                                <input wire:model.live="collectableAmount" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('collectableAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Paid Amount</label>
                                <input wire:model.live="paidAmount" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('paidAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Commission Type</label>
                                <input wire:model.live="commissionType" type="text" placeholder="flat / percentage / manual" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('commissionType') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Commission Rate</label>
                                <input wire:model.live="commissionRate" type="number" step="0.0001" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('commissionRate') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Commission Amount</label>
                                <input wire:model.live="commissionAmount" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('commissionAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Commission Status</label>
                                <select wire:model="commissionStatus" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    @foreach ($commissionStatusOptions as $commissionStatusOption)
                                        <option value="{{ $commissionStatusOption }}">{{ str($commissionStatusOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('commissionStatus') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div class="rounded-lg bg-gray-50 p-3 border border-gray-200">
                                <div class="text-xs font-semibold uppercase text-gray-500">Service Defaults</div>
                                <div class="mt-1 text-sm text-gray-700">
                                    Fee editable: <span class="font-medium">{{ $serviceFeeEditable ? 'Yes' : 'No' }}</span>
                                </div>
                                <div class="text-sm text-gray-700">
                                    Commission receive mode: <span class="font-medium">{{ $commissionReceiveModePreview ? str($commissionReceiveModePreview)->headline() : 'N/A' }}</span>
                                </div>
                                <div class="text-sm text-gray-700">
                                    Due: <span class="font-medium">{{ $dueAmount !== '' ? number_format((float) $dueAmount, 2) : '0.00' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 uppercase">Status & Tracking</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Status</label>
                                <select wire:model="transactionStatus" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    @foreach ($statusOptions as $statusOption)
                                        <option value="{{ $statusOption }}">{{ str($statusOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('transactionStatus') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Payment Status</label>
                                <select wire:model="paymentStatus" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    @foreach ($paymentStatusOptions as $paymentStatusOption)
                                        <option value="{{ $paymentStatusOption }}">{{ str($paymentStatusOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('paymentStatus') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Flow Status</label>
                                <select wire:model="flowStatus" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    @foreach ($flowStatusOptions as $flowStatusOption)
                                        <option value="{{ $flowStatusOption }}">{{ str($flowStatusOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('flowStatus') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Cash Status</label>
                                <select wire:model="cashStatus" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                    @foreach ($cashStatusOptions as $cashStatusOption)
                                        <option value="{{ $cashStatusOption }}">{{ str($cashStatusOption)->headline() }}</option>
                                    @endforeach
                                </select>
                                @error('cashStatus') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Platform</label>
                                <input wire:model="platform" type="text" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('platform') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex items-center gap-2 pt-7">
                                <input wire:model="requiresManualAction" type="checkbox" class="h-4 w-4 rounded border-gray-300">
                                <label class="text-sm text-gray-900">Requires Manual Action</label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Manual Action Type</label>
                            <input wire:model="manualActionType" type="text" placeholder="ussd_reply / offer_select" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                            @error('manualActionType') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Status Reason</label>
                            <textarea wire:model="statusReason" rows="3" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                            @error('statusReason') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 uppercase">Balance, Notes & Links</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Before Balance</label>
                                <input wire:model="beforeBalance" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('beforeBalance') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">After Balance</label>
                                <input wire:model="afterBalance" type="number" step="0.01" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('afterBalance') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Last SMS</label>
                            <select wire:model="lastSmsId" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                <option value="">No linked SMS</option>
                                @foreach ($smsRecords as $smsRecord)
                                    <option value="{{ $smsRecord->id }}">{{ $smsRecord->sms_uid }} - {{ \Illuminate\Support\Str::limit($smsRecord->msg, 40) }}</option>
                                @endforeach
                            </select>
                            @error('lastSmsId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Comment</label>
                            <textarea wire:model="comment" rows="2" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                            @error('comment') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Customer Note</label>
                            <textarea wire:model="customerNote" rows="2" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                            @error('customerNote') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Admin Note</label>
                            <textarea wire:model="adminNote" rows="2" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                            @error('adminNote') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 uppercase">Responses & Dates</h3>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Last Response Text</label>
                            <textarea wire:model="lastResponseText" rows="3" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none font-mono text-sm"></textarea>
                            @error('lastResponseText') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">Last USSD Text</label>
                            <textarea wire:model="lastUssdText" rows="3" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none font-mono text-sm"></textarea>
                            @error('lastUssdText') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Requested At</label>
                                <input wire:model="requestedAt" type="datetime-local" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('requestedAt') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Confirmed At</label>
                                <input wire:model="confirmedAt" type="datetime-local" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('confirmedAt') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Processing At</label>
                                <input wire:model="processingAt" type="datetime-local" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('processingAt') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Completed At</label>
                                <input wire:model="completedAt" type="datetime-local" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('completedAt') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Failed At</label>
                                <input wire:model="failedAt" type="datetime-local" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('failedAt') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Cancelled At</label>
                                <input wire:model="cancelledAt" type="datetime-local" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                                @error('cancelledAt') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-900">JSON Data</label>
                            <textarea wire:model="jsonData" rows="7" placeholder='{"key":"value"}' class="mt-1 w-full rounded-lg border border-gray-300 p-2 font-mono text-sm"></textarea>
                            @error('jsonData') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="block flex-1 rounded-lg border border-indigo-600 bg-indigo-600 px-12 py-3 text-sm font-medium text-white hover:bg-indigo-700 cursor-pointer">
                        {{ $editingTransactionId ? 'Update Transaction' : 'Create Transaction' }}
                    </button>
                    <button wire:click="closeTransactionModal" type="button" class="block flex-1 rounded-lg border border-gray-300 bg-white px-12 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showDetailModal') }" x-show="modalOpen" x-transition class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="w-full max-w-7xl rounded-lg bg-white p-6 shadow-lg my-4">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">Transaction Details</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ $selectedTransaction?->transaction_id }} @if($selectedTransaction?->service) - {{ $selectedTransaction?->service?->name }} @endif</p>
                </div>
                <div class="flex items-center gap-3">
                    @if ($selectedTransaction && (auth()->user()?->can('transaction.edit') || auth()->user()?->hasRole('superadmin') || auth()->user()?->hasRole('admin')))
                        <button wire:click="sendToDevice({{ $selectedTransaction->id }})" type="button" class="rounded border border-blue-600 bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 cursor-pointer">
                            Send To Device
                        </button>
                        <button wire:click="startAttempt({{ $selectedTransaction->id }})" type="button" class="rounded border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">
                            Start Attempt
                        </button>
                        <button wire:click="openManualActionModal({{ $selectedTransaction->id }})" type="button" class="rounded border border-orange-600 bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700 cursor-pointer">
                            Manual Action
                        </button>
                    @endif
                    <button wire:click="closeDetailModal" type="button" class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            @if ($selectedTransaction)
                <div class="mt-6 flex flex-wrap gap-2 border-b border-gray-200 pb-4">
                    <button wire:click="$set('detailTab', 'summary')" type="button" class="rounded-full px-4 py-2 text-sm font-medium {{ $detailTab === 'summary' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Summary</button>
                    <button wire:click="$set('detailTab', 'attempts')" type="button" class="rounded-full px-4 py-2 text-sm font-medium {{ $detailTab === 'attempts' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Attempts</button>
                    <button wire:click="$set('detailTab', 'manual-actions')" type="button" class="rounded-full px-4 py-2 text-sm font-medium {{ $detailTab === 'manual-actions' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Manual Actions</button>
                    <button wire:click="$set('detailTab', 'movements')" type="button" class="rounded-full px-4 py-2 text-sm font-medium {{ $detailTab === 'movements' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Timeline</button>
                    <button wire:click="$set('detailTab', 'messages')" type="button" class="rounded-full px-4 py-2 text-sm font-medium {{ $detailTab === 'messages' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Logs</button>
                </div>

                @if ($detailTab === 'summary')
                    <div class="mt-6 space-y-6">
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
                            @foreach (['requested' => 'Request', 'confirmed' => 'Confirmed', 'processing' => 'Processing', 'manual' => 'Manual Action', 'completed' => 'Completed'] as $stepKey => $stepLabel)
                                @php($stepState = $this->stepState($stepKey))
                                <div class="rounded-lg border px-4 py-3 {{ $stepState === 'done' ? 'border-green-200 bg-green-50' : ($stepState === 'active' ? 'border-orange-200 bg-orange-50' : ($stepState === 'failed' ? 'border-red-200 bg-red-50' : 'border-gray-200 bg-gray-50')) }}">
                                    <div class="text-xs font-semibold uppercase {{ $stepState === 'done' ? 'text-green-700' : ($stepState === 'active' ? 'text-orange-700' : ($stepState === 'failed' ? 'text-red-700' : 'text-gray-500')) }}">{{ $stepLabel }}</div>
                                    <div class="mt-2 text-sm font-medium text-gray-900">{{ str($stepState)->headline() }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                            <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                                <h3 class="text-sm font-semibold text-gray-900 uppercase">Overview</h3>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Status</dt>
                                        <dd class="mt-1"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->statusBadgeClass($selectedTransaction->status) }}">{{ str($selectedTransaction->status)->headline() }}</span></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Flow</dt>
                                        <dd class="mt-1"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->flowBadgeClass($selectedTransaction->flow_status) }}">{{ str($selectedTransaction->flow_status)->headline() }}</span></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Payment</dt>
                                        <dd class="mt-1"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->paymentBadgeClass($selectedTransaction->payment_status) }}">{{ str($selectedTransaction->payment_status)->headline() }}</span></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Cash</dt>
                                        <dd class="mt-1">{{ str($selectedTransaction->cash_status)->headline() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Category</dt>
                                        <dd class="mt-1">{{ $selectedTransaction->category?->name ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Type</dt>
                                        <dd class="mt-1">{{ $selectedTransaction->serviceType?->name ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Service</dt>
                                        <dd class="mt-1">{{ $selectedTransaction->service?->name ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Platform</dt>
                                        <dd class="mt-1">{{ $selectedTransaction->platform ?? 'N/A' }}</dd>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                                <h3 class="text-sm font-semibold text-gray-900 uppercase">Sender & Receiver</h3>
                                <div class="space-y-3 text-sm text-gray-700">
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs font-semibold uppercase text-gray-500">Sender</div>
                                        <div class="mt-1 font-medium text-gray-900">{{ $selectedTransaction->senderCustomer?->name ?? 'N/A' }}</div>
                                        <div>{{ $selectedTransaction->sender_phone ?? 'No sender phone' }}</div>
                                        <div class="text-xs text-gray-500">{{ $selectedTransaction->sender_account_number ?? 'No sender account' }}</div>
                                        @if ($selectedTransaction->sender_notify_phone)
                                            <div class="text-xs text-gray-500">Notify: {{ $selectedTransaction->sender_notify_phone }}</div>
                                        @endif
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs font-semibold uppercase text-gray-500">Receiver</div>
                                        <div class="mt-1 font-medium text-gray-900">{{ $selectedTransaction->receiverCustomer?->name ?? 'N/A' }}</div>
                                        <div>{{ $selectedTransaction->receiver_phone ?? 'No receiver phone' }}</div>
                                        <div class="text-xs text-gray-500">{{ $selectedTransaction->receiver_account_number ?? 'No receiver account' }}</div>
                                        @if ($selectedTransaction->receiver_notify_phone)
                                            <div class="text-xs text-gray-500">Notify: {{ $selectedTransaction->receiver_notify_phone }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                                <h3 class="text-sm font-semibold text-gray-900 uppercase">Amounts & Balance</h3>
                                <dl class="space-y-2 text-sm text-gray-700">
                                    <div class="flex justify-between gap-4"><dt>Amount</dt><dd class="font-medium">{{ number_format((float) $selectedTransaction->amount, 2) }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>Fee</dt><dd class="font-medium">{{ number_format((float) ($selectedTransaction->fee_amount ?? 0), 2) }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>Collectable</dt><dd class="font-medium">{{ number_format((float) ($selectedTransaction->collectable_amount ?? 0), 2) }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>Paid</dt><dd class="font-medium">{{ number_format((float) ($selectedTransaction->paid_amount ?? 0), 2) }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>Due</dt><dd class="font-medium">{{ number_format((float) ($selectedTransaction->due_amount ?? 0), 2) }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>Commission</dt><dd class="font-medium">{{ $selectedTransaction->commission_amount !== null ? number_format((float) $selectedTransaction->commission_amount, 2) : 'N/A' }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>Before Balance</dt><dd class="font-medium">{{ $selectedTransaction->before_balance !== null ? number_format((float) $selectedTransaction->before_balance, 2) : 'N/A' }}</dd></div>
                                    <div class="flex justify-between gap-4"><dt>After Balance</dt><dd class="font-medium">{{ $selectedTransaction->after_balance !== null ? number_format((float) $selectedTransaction->after_balance, 2) : 'N/A' }}</dd></div>
                                </dl>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                            <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                                <h3 class="text-sm font-semibold text-gray-900 uppercase">Responses & Linked Records</h3>
                                @if ($selectedTransaction->lastSms)
                                    <div class="rounded-lg bg-gray-50 p-3 text-sm text-gray-700">
                                        <div class="text-xs font-semibold uppercase text-gray-500">Last SMS</div>
                                        <div class="mt-1 font-medium">{{ $selectedTransaction->lastSms->sms_uid }}</div>
                                        <div class="text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($selectedTransaction->lastSms->msg, 120) }}</div>
                                        <a href="{{ route('admin.sms', ['search' => $selectedTransaction->lastSms->sms_uid]) }}" class="mt-2 inline-flex text-sm font-medium text-blue-600 hover:text-blue-800">Open Messages</a>
                                    </div>
                                @endif
                                @if ($selectedTransaction->last_response_text)
                                    <div>
                                        <div class="text-xs font-semibold uppercase text-gray-500">Last Response</div>
                                        <pre class="mt-1 rounded-lg border bg-gray-50 p-3 text-xs whitespace-pre-wrap">{{ $selectedTransaction->last_response_text }}</pre>
                                    </div>
                                @endif
                                @if ($selectedTransaction->last_ussd_text)
                                    <div>
                                        <div class="text-xs font-semibold uppercase text-gray-500">Last USSD</div>
                                        <pre class="mt-1 rounded-lg border bg-gray-50 p-3 text-xs whitespace-pre-wrap">{{ $selectedTransaction->last_ussd_text }}</pre>
                                    </div>
                                @endif
                                @if ($selectedTransaction->parentTransaction)
                                    <div class="rounded-lg border border-gray-200 p-3">
                                        <div class="text-xs font-semibold uppercase text-gray-500">Parent Transaction</div>
                                        <button wire:click="openDetailModal({{ $selectedTransaction->parentTransaction->id }}, 'summary')" type="button" class="mt-1 text-sm font-medium text-blue-600 hover:text-blue-800">
                                            {{ $selectedTransaction->parentTransaction->transaction_id }}
                                        </button>
                                    </div>
                                @endif
                                @if ($selectedTransaction->childTransactions->count() > 0)
                                    <div class="rounded-lg border border-gray-200 p-3">
                                        <div class="text-xs font-semibold uppercase text-gray-500">Child Transactions</div>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            @foreach ($selectedTransaction->childTransactions as $childTransaction)
                                                <button wire:click="openDetailModal({{ $childTransaction->id }}, 'summary')" type="button" class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200">
                                                    {{ $childTransaction->transaction_id }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="rounded-lg border border-gray-200 p-4 space-y-4">
                                <h3 class="text-sm font-semibold text-gray-900 uppercase">Notes & Metadata</h3>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Requested At</dt>
                                        <dd class="mt-1">{{ $selectedTransaction->requested_at?->format('d-m-Y H:i') ?? 'N/A' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase text-gray-500">Completed At</dt>
                                        <dd class="mt-1">{{ $selectedTransaction->completed_at?->format('d-m-Y H:i') ?? 'N/A' }}</dd>
                                    </div>
                                </div>
                                @if ($selectedTransaction->comment)
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Comment</div><div class="mt-1 text-sm text-gray-700">{{ $selectedTransaction->comment }}</div></div>
                                @endif
                                @if ($selectedTransaction->customer_note)
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Customer Note</div><div class="mt-1 text-sm text-gray-700">{{ $selectedTransaction->customer_note }}</div></div>
                                @endif
                                @if ($selectedTransaction->admin_note)
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Admin Note</div><div class="mt-1 text-sm text-gray-700">{{ $selectedTransaction->admin_note }}</div></div>
                                @endif
                                @if ($selectedTransaction->json_data)
                                    <div>
                                        <div class="text-xs font-semibold uppercase text-gray-500">JSON Data</div>
                                        <pre class="mt-1 rounded-lg border bg-gray-50 p-3 text-xs overflow-x-auto">{{ json_encode($selectedTransaction->json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @if ($detailTab === 'attempts')
                    <div class="mt-6 space-y-4 max-h-[70vh] overflow-y-auto pr-1">
                        @forelse ($selectedTransaction->attempts as $attempt)
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">Attempt #{{ $attempt->attempt_no }}</h3>
                                        <p class="text-sm text-gray-600">{{ $attempt->device?->device_name ?? 'No device' }} - {{ $attempt->simCard?->mobile_number ?? 'No SIM' }}</p>
                                    </div>
                                    <div class="space-y-1 text-right">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->statusBadgeClass($attempt->status === 'success' ? 'success' : ($attempt->status === 'failed' ? 'failed' : 'processing')) }}">
                                            {{ str($attempt->status)->headline() }}
                                        </span>
                                        @if ($attempt->manual_action_status)
                                            <div class="text-xs text-gray-500">Manual: {{ str($attempt->manual_action_status)->headline() }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3 text-sm text-gray-700">
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Started</div><div class="mt-1">{{ $attempt->started_at?->format('d-m-Y H:i') ?? 'N/A' }}</div></div>
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Ended</div><div class="mt-1">{{ $attempt->ended_at?->format('d-m-Y H:i') ?? 'N/A' }}</div></div>
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Related Items</div><div class="mt-1">{{ $attempt->messages->count() }} logs - {{ $attempt->manualActions->count() }} manual - {{ $attempt->movements->count() }} movements</div></div>
                                </div>
                                @if ($attempt->response_summary || $attempt->fail_reason)
                                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        @if ($attempt->response_summary)
                                            <div>
                                                <div class="text-xs font-semibold uppercase text-gray-500">Response Summary</div>
                                                <div class="mt-1 rounded-lg bg-gray-50 p-3 text-sm text-gray-700">{{ $attempt->response_summary }}</div>
                                            </div>
                                        @endif
                                        @if ($attempt->fail_reason)
                                            <div>
                                                <div class="text-xs font-semibold uppercase text-gray-500">Fail Reason</div>
                                                <div class="mt-1 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $attempt->fail_reason }}</div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-500">No attempts recorded yet.</div>
                        @endforelse
                    </div>
                @endif

                @if ($detailTab === 'manual-actions')
                    <div class="mt-6 space-y-4 max-h-[70vh] overflow-y-auto pr-1">
                        @forelse ($selectedTransaction->manualActions as $manualAction)
                            <div class="rounded-lg border {{ $manualAction->status === 'pending' ? 'border-orange-200 bg-orange-50' : 'border-gray-200 bg-white' }} p-4">
                                <div class="flex flex-wrap items-start justify-between gap-4">
                                    <div>
                                        <div class="text-xs font-semibold uppercase text-gray-500">{{ str($manualAction->action_type)->headline() }}</div>
                                        <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ $manualAction->title }}</h3>
                                        @if ($manualAction->description)
                                            <p class="mt-1 text-sm text-gray-700">{{ $manualAction->description }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $manualAction->status === 'pending' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800' }}">
                                            {{ str($manualAction->status)->headline() }}
                                        </span>
                                        <div class="mt-1 text-xs text-gray-500">Requested {{ $manualAction->requested_at?->format('d-m-Y H:i') ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3 text-sm text-gray-700">
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Input Type</div><div class="mt-1">{{ str($manualAction->input_type)->headline() }}</div></div>
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Requested By</div><div class="mt-1">{{ $manualAction->requestedBy?->name ?? 'System' }}</div></div>
                                    <div><div class="text-xs font-semibold uppercase text-gray-500">Resolved By</div><div class="mt-1">{{ $manualAction->resolvedBy?->name ?? 'Pending' }}</div></div>
                                </div>
                                @if ($manualAction->input_options)
                                    <div class="mt-4">
                                        <div class="text-xs font-semibold uppercase text-gray-500">Input Options</div>
                                        <pre class="mt-1 rounded-lg border bg-white p-3 text-xs overflow-x-auto">{{ json_encode($manualAction->input_options, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                @endif
                                @if ($manualAction->input_value)
                                    <div class="mt-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                                        Response: {{ $manualAction->input_value }}
                                    </div>
                                @endif
                                @if ($manualAction->status === 'pending' && (auth()->user()?->can('transaction.manual_action.respond') || auth()->user()?->can('transaction.edit') || auth()->user()?->hasRole('superadmin') || auth()->user()?->hasRole('admin')))
                                    <div class="mt-4">
                                        <button wire:click="openManualReplyModal({{ $manualAction->id }})" type="button" class="rounded border border-orange-600 bg-orange-600 px-4 py-2 text-sm font-medium text-white hover:bg-orange-700 cursor-pointer">
                                            Reply
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-500">No manual actions logged yet.</div>
                        @endforelse
                    </div>
                @endif

                @if ($detailTab === 'movements')
                    <div class="mt-6 max-h-[70vh] overflow-y-auto pr-1">
                        @forelse ($selectedTransaction->movements as $movement)
                            <div class="relative pl-8 pb-6">
                                <span class="absolute left-0 top-1 h-3 w-3 rounded-full {{ $movement->new_status === 'success' ? 'bg-green-500' : ($movement->new_status === 'failed' ? 'bg-red-500' : ($movement->action === 'manual_action_requested' ? 'bg-orange-500' : 'bg-blue-500')) }}"></span>
                                @if (! $loop->last)
                                    <span class="absolute left-[5px] top-4 h-full w-px bg-gray-200"></span>
                                @endif
                                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                                    <div class="flex flex-wrap items-start justify-between gap-4">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->panelBadgeClass($movement->panel) }}">{{ str($movement->panel)->headline() }}</span>
                                                <span class="text-sm font-semibold text-gray-900">{{ $movement->title }}</span>
                                            </div>
                                            <div class="mt-1 text-sm text-gray-600">{{ $movement->message ?? 'No extra message.' }}</div>
                                        </div>
                                        <div class="text-right text-xs text-gray-500">
                                            <div>{{ $movement->action_time?->format('d-m-Y H:i:s') }}</div>
                                            <div>{{ $movement->actor_name ?? 'System' }}{{ $movement->actor_role ? ' - '.$movement->actor_role : '' }}</div>
                                        </div>
                                    </div>
                                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-4 text-sm text-gray-700">
                                        <div><div class="text-xs font-semibold uppercase text-gray-500">Action</div><div class="mt-1">{{ str($movement->action)->headline() }}</div></div>
                                        <div><div class="text-xs font-semibold uppercase text-gray-500">Status Change</div><div class="mt-1">{{ $movement->old_status ? str($movement->old_status)->headline().' -> ' : '' }}{{ $movement->new_status ? str($movement->new_status)->headline() : 'N/A' }}</div></div>
                                        <div><div class="text-xs font-semibold uppercase text-gray-500">Cash</div><div class="mt-1">{{ $movement->cash_status ? str($movement->cash_status)->headline() : 'N/A' }}{{ $movement->cash_amount ? ' - '.number_format((float) $movement->cash_amount, 2) : '' }}</div></div>
                                        <div><div class="text-xs font-semibold uppercase text-gray-500">SMS Link</div><div class="mt-1">{{ $movement->sms?->sms_uid ?? 'N/A' }}</div></div>
                                    </div>
                                    @if ($movement->meta)
                                        <pre class="mt-4 rounded-lg border bg-gray-50 p-3 text-xs overflow-x-auto">{{ json_encode($movement->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-500">No movement timeline yet.</div>
                        @endforelse
                    </div>
                @endif

                @if ($detailTab === 'messages')
                    <div class="mt-6 space-y-4 max-h-[70vh] overflow-y-auto pr-1">
                        @forelse ($selectedTransaction->messages as $message)
                            <div class="rounded-lg border border-gray-200 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $this->panelBadgeClass($message->source) }}">{{ str($message->source)->headline() }}</span>
                                            <span class="text-sm font-semibold text-gray-900">{{ str($message->message_type)->headline() }}</span>
                                        </div>
                                        <div class="mt-2 rounded-lg bg-gray-50 p-3 text-sm text-gray-700 whitespace-pre-wrap">{{ $message->message_body ?? 'No body stored.' }}</div>
                                    </div>
                                    <div class="text-right text-xs text-gray-500">
                                        <div>{{ $message->created_at?->format('d-m-Y H:i:s') }}</div>
                                        <div>{{ $message->direction ? str($message->direction)->headline() : 'Internal' }}</div>
                                    </div>
                                </div>
                                @if ($message->meta)
                                    <pre class="mt-4 rounded-lg border bg-white p-3 text-xs overflow-x-auto">{{ json_encode($message->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center text-gray-500">No non-SMS logs recorded yet.</div>
                        @endforelse
                    </div>
                @endif
            @endif
        </div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showManualActionModal') }" x-show="modalOpen" x-transition class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-lg">
            <div class="flex items-start justify-between">
                <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">Create Manual Action</h2>
                <button wire:click="closeManualActionModal" type="button" class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form wire:submit.prevent="saveManualAction" class="space-y-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-900">Action Type</label>
                    <input wire:model="manualActionActionType" type="text" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('manualActionActionType') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">Title</label>
                    <input wire:model="manualActionTitle" type="text" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                    @error('manualActionTitle') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">Description</label>
                    <textarea wire:model="manualActionDescription" rows="3" class="mt-1 w-full rounded-lg border border-gray-300 p-2 resize-none"></textarea>
                    @error('manualActionDescription') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Input Type</label>
                        <select wire:model="manualActionInputType" class="mt-1 w-full rounded-lg border border-gray-300 p-2">
                            <option value="text">Text</option>
                            <option value="number">Number</option>
                            <option value="select">Select</option>
                        </select>
                        @error('manualActionInputType') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-900">Target Transaction</label>
                        <input value="{{ $manualActionTransactionId }}" type="text" readonly class="mt-1 w-full rounded-lg border border-gray-300 bg-gray-50 p-2 text-gray-600">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">Input Options JSON</label>
                    <textarea wire:model="manualActionInputOptionsJson" rows="4" placeholder='["*", "29"] or {"1":"Offer A"}' class="mt-1 w-full rounded-lg border border-gray-300 p-2 font-mono text-sm"></textarea>
                    @error('manualActionInputOptionsJson') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-900">Extra JSON Data</label>
                    <textarea wire:model="manualActionJsonData" rows="4" class="mt-1 w-full rounded-lg border border-gray-300 p-2 font-mono text-sm"></textarea>
                    @error('manualActionJsonData') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="block flex-1 rounded-lg border border-orange-600 bg-orange-600 px-12 py-3 text-sm font-medium text-white hover:bg-orange-700 cursor-pointer">Create Manual Action</button>
                    <button wire:click="closeManualActionModal" type="button" class="block flex-1 rounded-lg border border-gray-300 bg-white px-12 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div x-cloak x-data="{ modalOpen: @entangle('showManualReplyModal') }" x-show="modalOpen" x-transition class="fixed inset-0 z-50 grid place-content-center bg-black/50 p-4 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="w-full max-w-xl rounded-lg bg-white p-6 shadow-lg">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">Respond To Manual Action</h2>
                    <p class="mt-1 text-sm text-gray-600">{{ $replyingManualAction?->title }}</p>
                </div>
                <button wire:click="closeManualReplyModal" type="button" class="cursor-pointer rounded-full p-2 text-gray-400 hover:bg-gray-50 hover:text-gray-600 focus:outline-none" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            @if ($replyingManualAction)
                <div class="mt-4 rounded-lg border border-orange-200 bg-orange-50 p-4 text-sm text-orange-900">
                    <div class="font-semibold">{{ $replyingManualAction->description ?: $replyingManualAction->title }}</div>
                    @if ($replyingManualAction->input_options)
                        <pre class="mt-3 rounded-lg border border-orange-200 bg-white p-3 text-xs overflow-x-auto">{{ json_encode($replyingManualAction->input_options, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    @endif
                </div>
            @endif
            <form wire:submit.prevent="submitManualReply" class="space-y-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-900">Reply Value</label>
                    <input wire:model="manualResponseValue" type="text" placeholder="Example: * or 29" class="mt-1 w-full rounded-lg border border-gray-300 p-2 font-mono">
                    @error('manualResponseValue') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="block flex-1 rounded-lg border border-orange-600 bg-orange-600 px-12 py-3 text-sm font-medium text-white hover:bg-orange-700 cursor-pointer">Send Reply</button>
                    <button wire:click="closeManualReplyModal" type="button" class="block flex-1 rounded-lg border border-gray-300 bg-white px-12 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
           