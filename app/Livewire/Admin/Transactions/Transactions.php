<?php

namespace App\Livewire\Admin\Transactions;

use App\Actions\Transaction\CalculateTransactionFinancialsAction;
use App\Actions\Transaction\DispatchTransactionToDeviceAction;
use App\Actions\Transaction\RequestTransactionManualActionAction;
use App\Actions\Transaction\ResolveTransactionManualActionAction;
use App\Actions\Transaction\SaveTransactionAction;
use App\Actions\Transaction\StartTransactionAttemptAction;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Device;
use App\Models\Service;
use App\Models\ServiceType;
use App\Models\SimCard;
use App\Models\Sms;
use App\Models\Transaction;
use App\Models\TransactionManualAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Transactions extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $serviceTypeFilter = '';
    public $serviceFilter = '';
    public $statusFilter = '';
    public $paymentStatusFilter = '';
    public $flowStatusFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $showTransactionModal = false;
    public $showDetailModal = false;
    public $showManualActionModal = false;
    public $showManualReplyModal = false;
    public $detailTab = 'summary';
    public $editingTransactionId = null;
    public $selectedTransaction = null;
    public $replyingManualAction = null;
    public $manualActionTransactionId = null;
    public $parentTransactionId = '';
    public $transactionCode = '';
    public $categoryId = '';
    public $serviceTypeId = '';
    public $serviceId = '';
    public $simCardId = '';
    public $deviceId = '';
    public $senderCustomerId = '';
    public $senderAccountNumber = '';
    public $senderPhone = '';
    public $senderNotifyPhone = '';
    public $receiverCustomerId = '';
    public $receiverAccountNumber = '';
    public $receiverPhone = '';
    public $receiverNotifyPhone = '';
    public $transactionType = Transaction::TYPE_SERVICE;
    public $transactionSubtype = '';
    public $transactionStatus = Transaction::STATUS_PENDING;
    public $paymentStatus = Transaction::PAYMENT_STATUS_UNPAID;
    public $flowStatus = Transaction::FLOW_STATUS_REQUESTED;
    public $amount = 0;
    public $feeType = '';
    public $feeRate = '';
    public $baseFeeAmount = '';
    public $feeAmount = '';
    public $feeMode = Transaction::FEE_MODE_AUTO;
    public $collectableAmount = '';
    public $paidAmount = '';
    public $dueAmount = '';
    public $commissionType = '';
    public $commissionRate = '';
    public $commissionAmount = '';
    public $commissionStatus = Transaction::COMMISSION_STATUS_NOT_APPLICABLE;
    public $beforeBalance = '';
    public $afterBalance = '';
    public $requiresManualAction = false;
    public $manualActionType = '';
    public $cashStatus = Transaction::CASH_STATUS_UNPAID;
    public $statusReason = '';
    public $comment = '';
    public $customerNote = '';
    public $adminNote = '';
    public $serviceCode = '';
    public $platform = 'admin';
    public $lastSmsId = '';
    public $lastResponseText = '';
    public $lastUssdText = '';
    public $requestedAt = '';
    public $confirmedAt = '';
    public $processingAt = '';
    public $completedAt = '';
    public $failedAt = '';
    public $cancelledAt = '';
    public $refundedAt = '';
    public $jsonData = '';
    public $manualActionActionType = 'ussd_reply';
    public $manualActionTitle = '';
    public $manualActionDescription = '';
    public $manualActionInputType = 'text';
    public $manualActionInputOptionsJson = '';
    public $manualActionJsonData = '';
    public $manualResponseValue = '';
    public $categories;
    public $serviceTypes;
    public $services;
    public $customers;
    public $simCards;
    public $devices;
    public $smsRecords;
    public $parentTransactions;
    public $availableServiceTypes;
    public $availableServices;
    public $serviceFeeEditable = false;
    public $commissionReceiveModePreview = '';

    public function mount(): void
    {
        $this->authorizePage();
        $this->loadReferenceData();
        $this->availableServiceTypes = collect();
        $this->availableServices = collect();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['categoryFilter', 'serviceTypeFilter', 'serviceFilter', 'statusFilter', 'paymentStatusFilter', 'flowStatusFilter', 'dateFrom', 'dateTo'], true)) {
            $this->resetPage();
        }
        if ($property === 'categoryId') {
            $this->syncAvailableServiceTypes();
            $this->serviceTypeId = '';
            $this->serviceId = '';
            $this->availableServices = collect();
            $this->syncBalanceSnapshot();
        }
        if ($property === 'serviceTypeId') {
            $this->syncAvailableServices();
            $this->serviceId = '';
        }
        if ($property === 'serviceId') {
            $this->applySelectedServiceDefaults();
        }
        if (in_array($property, ['amount', 'feeType', 'feeRate', 'baseFeeAmount', 'feeAmount', 'feeMode', 'collectableAmount', 'paidAmount', 'paymentStatus', 'commissionType', 'commissionRate', 'commissionAmount', 'transactionStatus'], true)) {
            $this->refreshFinancialPreview();
        }
    }

    public function openCreateModal(): void
    {
        if (! $this->authorizeAction('transaction.create')) {
            return;
        }
        $this->resetTransactionForm();
        $this->showTransactionModal = true;
    }

    public function openEditModal(int $transactionId): void
    {
        if (! $this->authorizeAction('transaction.edit')) {
            return;
        }
        $transaction = Transaction::with(['category', 'serviceType', 'service'])->find($transactionId);
        if (! $transaction) {
            $this->toast('error', 'Transaction not found.');
            return;
        }
        $this->loadTransactionIntoForm($transaction);
        $this->showTransactionModal = true;
    }

    public function closeTransactionModal(): void
    {
        $this->showTransactionModal = false;
        $this->resetTransactionForm();
    }

    public function saveTransaction(SaveTransactionAction $saveTransactionAction): void
    {
        $permission = $this->editingTransactionId ? 'transaction.edit' : 'transaction.create';
        if (! $this->authorizeAction($permission)) {
            return;
        }
        $this->validateTransactionForm();
        $jsonData = $this->decodeJsonField($this->jsonData, 'jsonData');
        if ($this->getErrorBag()->has('jsonData')) {
            return;
        }
        $transaction = $this->editingTransactionId ? Transaction::find($this->editingTransactionId) : null;
        if ($this->editingTransactionId && ! $transaction) {
            $this->toast('error', 'Transaction not found.');
            return;
        }
        try {
            $saved = $saveTransactionAction->execute(
                data: array_merge($this->transactionPayload(), ['json_data' => $jsonData]),
                transaction: $transaction,
                user: auth()->user(),
            );
            $this->toast('success', $this->editingTransactionId ? 'Transaction updated successfully.' : 'Transaction created successfully.');
            $this->closeTransactionModal();
            $this->loadReferenceData();
            if ($this->selectedTransaction?->id === $saved->id) {
                $this->loadSelectedTransaction($saved->id, $this->detailTab);
            }
        } catch (\Throwable $exception) {
            $this->toast('error', 'Error saving transaction: '.$exception->getMessage());
        }
    }

    public function openDetailModal(int $transactionId, string $tab = 'summary'): void
    {
        if (! $this->authorizeAction('transaction.view')) {
            return;
        }
        $this->loadSelectedTransaction($transactionId, $tab);
    }

    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedTransaction = null;
        $this->detailTab = 'summary';
    }

    public function deleteTransaction(int $transactionId): void
    {
        if (! $this->authorizeAction('transaction.delete')) {
            return;
        }
        try {
            DB::transaction(function () use ($transactionId): void {
                $transaction = Transaction::find($transactionId);
                if (! $transaction) {
                    throw new \RuntimeException('Transaction not found.');
                }
                $transaction->delete();
            });
            if ($this->selectedTransaction?->id === $transactionId) {
                $this->closeDetailModal();
            }
            $this->toast('success', 'Transaction deleted successfully.');
            $this->loadReferenceData();
            $this->resetPage();
        } catch (\Throwable $exception) {
            $this->toast('error', 'Error deleting transaction: '.$exception->getMessage());
        }
    }

    public function startAttempt(int $transactionId, StartTransactionAttemptAction $startTransactionAttemptAction): void
    {
        if (! $this->authorizeAction('transaction.edit')) {
            return;
        }
        $transaction = Transaction::find($transactionId);
        if (! $transaction) {
            $this->toast('error', 'Transaction not found.');
            return;
        }
        try {
            $attempt = $startTransactionAttemptAction->execute($transaction, auth()->user());
            $this->toast('success', "Attempt #{$attempt->attempt_no} started.");
            $this->refreshSelectedIfNeeded($transactionId, 'attempts');
        } catch (\Throwable $exception) {
            $this->toast('error', 'Unable to start attempt: '.$exception->getMessage());
        }
    }

    public function sendToDevice(int $transactionId, DispatchTransactionToDeviceAction $dispatchTransactionToDeviceAction): void
    {
        if (! $this->authorizeAction('transaction.edit')) {
            return;
        }
        $transaction = Transaction::with('service')->find($transactionId);
        if (! $transaction) {
            $this->toast('error', 'Transaction not found.');
            return;
        }
        try {
            $attempt = $dispatchTransactionToDeviceAction->execute($transaction, auth()->user());
            $this->toast('success', "Transaction sent to device on attempt #{$attempt->attempt_no}.");
            $this->refreshSelectedIfNeeded($transactionId, 'attempts');
        } catch (\Throwable $exception) {
            $this->toast('error', 'Unable to send transaction to device: '.$exception->getMessage());
        }
    }

    public function openManualActionModal(?int $transactionId = null): void
    {
        if (! $this->authorizeAction('transaction.edit')) {
            return;
        }
        $transactionId ??= $this->selectedTransaction?->id;
        if (! $transactionId) {
            $this->toast('error', 'Please select a transaction first.');
            return;
        }
        $this->resetManualActionForm();
        $this->manualActionTransactionId = $transactionId;
        $this->showManualActionModal = true;
    }

    public function closeManualActionModal(): void
    {
        $this->showManualActionModal = false;
        $this->manualActionTransactionId = null;
        $this->resetManualActionForm();
    }

    public function saveManualAction(RequestTransactionManualActionAction $requestTransactionManualActionAction): void
    {
        if (! $this->authorizeAction('transaction.edit')) {
            return;
        }
        $this->validate([
            'manualActionTransactionId' => ['required', 'exists:transactions,id'],
            'manualActionActionType' => ['required', 'string', 'max:100'],
            'manualActionTitle' => ['required', 'string', 'max:255'],
            'manualActionDescription' => ['nullable', 'string'],
            'manualActionInputType' => ['required', Rule::in(['text', 'number', 'select'])],
            'manualActionInputOptionsJson' => ['nullable', 'string'],
            'manualActionJsonData' => ['nullable', 'string'],
        ]);
        $inputOptions = $this->decodeJsonField($this->manualActionInputOptionsJson, 'manualActionInputOptionsJson');
        $jsonData = $this->decodeJsonField($this->manualActionJsonData, 'manualActionJsonData');
        if ($this->getErrorBag()->has('manualActionInputOptionsJson') || $this->getErrorBag()->has('manualActionJsonData')) {
            return;
        }
        $transaction = Transaction::find($this->manualActionTransactionId);
        if (! $transaction) {
            $this->toast('error', 'Transaction not found.');
            return;
        }
        try {
            $requestTransactionManualActionAction->execute($transaction, [
                'action_type' => $this->manualActionActionType,
                'title' => $this->manualActionTitle,
                'description' => $this->manualActionDescription,
                'input_type' => $this->manualActionInputType,
                'input_options' => $inputOptions,
                'json_data' => $jsonData,
            ], auth()->user());
            $this->toast('success', 'Manual action created successfully.');
            $this->closeManualActionModal();
            $this->refreshSelectedIfNeeded($transaction->id, 'manual-actions');
        } catch (\Throwable $exception) {
            $this->toast('error', 'Unable to create manual action: '.$exception->getMessage());
        }
    }

    public function openManualReplyModal(int $manualActionId): void
    {
        if (! $this->authorizeAction('transaction.manual_action.respond', 'transaction.edit')) {
            return;
        }
        if (! $this->selectedTransaction) {
            return;
        }
        $manualAction = $this->selectedTransaction->manualActions->firstWhere('id', $manualActionId);
        if (! $manualAction) {
            $this->toast('error', 'Manual action not found.');
            return;
        }
        $this->replyingManualAction = $manualAction;
        $this->manualResponseValue = '';
        $this->showManualReplyModal = true;
    }

    public function closeManualReplyModal(): void
    {
        $this->showManualReplyModal = false;
        $this->replyingManualAction = null;
        $this->manualResponseValue = '';
    }

    public function submitManualReply(ResolveTransactionManualActionAction $resolveTransactionManualActionAction): void
    {
        if (! $this->authorizeAction('transaction.manual_action.respond', 'transaction.edit')) {
            return;
        }
        $this->validate(['manualResponseValue' => ['required', 'string', 'max:500']]);
        if (! $this->replyingManualAction) {
            $this->toast('error', 'Manual action not found.');
            return;
        }
        try {
            $resolveTransactionManualActionAction->execute($this->replyingManualAction, $this->manualResponseValue, auth()->user());
            $transactionId = $this->replyingManualAction->transaction_id;
            $this->toast('success', 'Manual reply submitted successfully.');
            $this->closeManualReplyModal();
            $this->refreshSelectedIfNeeded($transactionId, 'manual-actions');
        } catch (\Throwable $exception) {
            $this->toast('error', 'Unable to submit manual reply: '.$exception->getMessage());
        }
    }

    public function render()
    {
        $transactions = Transaction::query()
            ->with(['category', 'serviceType', 'service', 'senderCustomer', 'receiverCustomer', 'latestAttempt'])
            ->withCount([
                'attempts',
                'manualActions',
                'manualActions as pending_manual_actions_count' => fn (Builder $query) => $query->where('status', TransactionManualAction::STATUS_PENDING),
            ])
            ->search($this->search)
            ->when($this->categoryFilter, fn (Builder $query) => $query->where('category_id', $this->categoryFilter))
            ->when($this->serviceTypeFilter, fn (Builder $query) => $query->where('service_type_id', $this->serviceTypeFilter))
            ->when($this->serviceFilter, fn (Builder $query) => $query->where('service_id', $this->serviceFilter))
            ->when($this->statusFilter, fn (Builder $query) => $query->where('status', $this->statusFilter))
            ->when($this->paymentStatusFilter, fn (Builder $query) => $query->where('payment_status', $this->paymentStatusFilter))
            ->when($this->flowStatusFilter, fn (Builder $query) => $query->where('flow_status', $this->flowStatusFilter))
            ->when($this->dateFrom, function (Builder $query): void {
                $query->where(function (Builder $builder): void {
                    $builder->whereDate('requested_at', '>=', $this->dateFrom)
                        ->orWhere(function (Builder $nested): void {
                            $nested->whereNull('requested_at')->whereDate('created_at', '>=', $this->dateFrom);
                        });
                });
            })
            ->when($this->dateTo, function (Builder $query): void {
                $query->where(function (Builder $builder): void {
                    $builder->whereDate('requested_at', '<=', $this->dateTo)
                        ->orWhere(function (Builder $nested): void {
                            $nested->whereNull('requested_at')->whereDate('created_at', '<=', $this->dateTo);
                        });
                });
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.transactions.transactions', [
            'transactions' => $transactions,
            'statusOptions' => Transaction::statuses(),
            'paymentStatusOptions' => Transaction::paymentStatuses(),
            'flowStatusOptions' => Transaction::flowStatuses(),
            'cashStatusOptions' => Transaction::cashStatuses(),
            'feeTypeOptions' => Transaction::feeTypes(),
            'feeModeOptions' => Transaction::feeModes(),
            'commissionStatusOptions' => Transaction::commissionStatuses(),
            'transactionTypeOptions' => [Transaction::TYPE_SERVICE, Transaction::TYPE_COMMISSION],
        ])->layout('layouts.admin.admin');
    }

    public function statusBadgeClass(?string $value): string
    {
        return match ($value) {
            Transaction::STATUS_SUCCESS => 'bg-green-100 text-green-800',
            Transaction::STATUS_FAILED, Transaction::STATUS_CANCELLED => 'bg-red-100 text-red-800',
            Transaction::STATUS_PROCESSING => 'bg-blue-100 text-blue-800',
            Transaction::STATUS_CONFIRMED => 'bg-indigo-100 text-indigo-800',
            Transaction::STATUS_REFUNDED => 'bg-orange-100 text-orange-800',
            default => 'bg-yellow-100 text-yellow-800',
        };
    }

    public function paymentBadgeClass(?string $value): string
    {
        return match ($value) {
            Transaction::PAYMENT_STATUS_PAID => 'bg-green-100 text-green-800',
            Transaction::PAYMENT_STATUS_PARTIAL => 'bg-yellow-100 text-yellow-800',
            Transaction::PAYMENT_STATUS_REFUNDED => 'bg-orange-100 text-orange-800',
            default => 'bg-red-100 text-red-800',
        };
    }

    public function flowBadgeClass(?string $value): string
    {
        return match ($value) {
            Transaction::FLOW_STATUS_COMPLETED => 'bg-green-100 text-green-800',
            Transaction::FLOW_STATUS_AWAITING_MANUAL_ACTION => 'bg-orange-100 text-orange-800',
            Transaction::FLOW_STATUS_PROCESSING => 'bg-blue-100 text-blue-800',
            Transaction::FLOW_STATUS_CONFIRMED => 'bg-indigo-100 text-indigo-800',
            Transaction::FLOW_STATUS_FAILED, Transaction::FLOW_STATUS_CANCELLED => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function panelBadgeClass(?string $value): string
    {
        return match ($value) {
            'admin' => 'bg-slate-100 text-slate-800',
            'customer' => 'bg-cyan-100 text-cyan-800',
            'device' => 'bg-blue-100 text-blue-800',
            'system' => 'bg-violet-100 text-violet-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function stepState(string $step): string
    {
        if (! $this->selectedTransaction) {
            return 'pending';
        }
        $transaction = $this->selectedTransaction;
        return match ($step) {
            'requested' => $transaction->requested_at ? 'done' : 'pending',
            'confirmed' => $transaction->confirmed_at ? 'done' : 'pending',
            'processing' => $transaction->processing_at ? 'done' : 'pending',
            'manual' => $transaction->requires_manual_action ? 'active' : 'pending',
            'completed' => $transaction->completed_at ? 'done' : ($transaction->status === Transaction::STATUS_FAILED ? 'failed' : 'pending'),
            default => 'pending',
        };
    }

    private function validateTransactionForm(): void
    {
        $this->validate([
            'parentTransactionId' => ['nullable', 'exists:transactions,id'],
            'transactionCode' => ['nullable', 'string', 'max:255', Rule::unique('transactions', 'transaction_id')->ignore($this->editingTransactionId)],
            'categoryId' => ['nullable', 'exists:categories,id'],
            'serviceTypeId' => ['nullable', 'exists:service_types,id'],
            'serviceId' => ['nullable', 'exists:services,id'],
            'simCardId' => ['nullable', 'exists:sim_cards,id'],
            'deviceId' => ['nullable', 'exists:devices,id'],
            'senderCustomerId' => ['nullable', 'exists:customers,id'],
            'senderAccountNumber' => ['nullable', 'string', 'max:255'],
            'senderPhone' => ['nullable', 'string', 'max:30'],
            'senderNotifyPhone' => ['nullable', 'string', 'max:30'],
            'receiverCustomerId' => ['nullable', 'exists:customers,id'],
            'receiverAccountNumber' => ['nullable', 'string', 'max:255'],
            'receiverPhone' => ['nullable', 'string', 'max:30'],
            'receiverNotifyPhone' => ['nullable', 'string', 'max:30'],
            'transactionType' => ['required', 'string', 'max:100'],
            'transactionSubtype' => ['nullable', 'string', 'max:255'],
            'transactionStatus' => ['required', Rule::in(Transaction::statuses())],
            'paymentStatus' => ['nullable', Rule::in(Transaction::paymentStatuses())],
            'flowStatus' => ['nullable', Rule::in(Transaction::flowStatuses())],
            'amount' => ['required', 'numeric', 'min:0'],
            'feeType' => ['nullable', Rule::in(Transaction::feeTypes())],
            'feeRate' => ['nullable', 'numeric', 'min:0'],
            'baseFeeAmount' => ['nullable', 'numeric', 'min:0'],
            'feeAmount' => ['nullable', 'numeric', 'min:0'],
            'feeMode' => ['nullable', Rule::in(Transaction::feeModes())],
            'collectableAmount' => ['nullable', 'numeric', 'min:0'],
            'paidAmount' => ['nullable', 'numeric', 'min:0'],
            'dueAmount' => ['nullable', 'numeric', 'min:0'],
            'commissionType' => ['nullable', 'string', 'max:100'],
            'commissionRate' => ['nullable', 'numeric', 'min:0'],
            'commissionAmount' => ['nullable', 'numeric', 'min:0'],
            'commissionStatus' => ['nullable', Rule::in(Transaction::commissionStatuses())],
            'beforeBalance' => ['nullable', 'numeric'],
            'afterBalance' => ['nullable', 'numeric'],
            'requiresManualAction' => ['boolean'],
            'manualActionType' => ['nullable', 'string', 'max:100'],
            'cashStatus' => ['nullable', Rule::in(Transaction::cashStatuses())],
            'statusReason' => ['nullable', 'string'],
            'comment' => ['nullable', 'string'],
            'customerNote' => ['nullable', 'string'],
            'adminNote' => ['nullable', 'string'],
            'serviceCode' => ['nullable', 'string', 'max:255'],
            'platform' => ['nullable', 'string', 'max:255'],
            'lastSmsId' => ['nullable', 'exists:sms,id'],
            'lastResponseText' => ['nullable', 'string'],
            'lastUssdText' => ['nullable', 'string'],
            'requestedAt' => ['nullable', 'date'],
            'confirmedAt' => ['nullable', 'date'],
            'processingAt' => ['nullable', 'date'],
            'completedAt' => ['nullable', 'date'],
            'failedAt' => ['nullable', 'date'],
            'cancelledAt' => ['nullable', 'date'],
            'refundedAt' => ['nullable', 'date'],
            'jsonData' => ['nullable', 'string'],
        ]);
        if ($this->parentTransactionId && (int) $this->parentTransactionId === (int) $this->editingTransactionId) {
            $this->addError('parentTransactionId', 'A transaction cannot be its own parent.');
        }
        if ($this->serviceTypeId && $this->categoryId) {
            $serviceType = ServiceType::with('categories')->find($this->serviceTypeId);
            if ($serviceType && $serviceType->categories->where('id', (int) $this->categoryId)->isEmpty()) {
                $this->addError('serviceTypeId', 'Selected type does not belong to the selected category.');
            }
        }
        if ($this->serviceId) {
            $service = Service::find($this->serviceId);
            if ($service && $this->categoryId && (int) $service->category_id !== (int) $this->categoryId) {
                $this->addError('serviceId', 'Selected service does not belong to the selected category.');
            }
            if ($service && $this->serviceTypeId && (int) $service->service_type_id !== (int) $this->serviceTypeId) {
                $this->addError('serviceId', 'Selected service does not belong to the selected type.');
            }
        }
    }

    private function transactionPayload(): array
    {
        return [
            'parent_transaction_id' => $this->nullableId($this->parentTransactionId),
            'transaction_id' => $this->nullableString($this->transactionCode),
            'category_id' => $this->nullableId($this->categoryId),
            'service_type_id' => $this->nullableId($this->serviceTypeId),
            'service_id' => $this->nullableId($this->serviceId),
            'sim_card_id' => $this->nullableId($this->simCardId),
            'device_id' => $this->nullableId($this->deviceId),
            'sender_customer_id' => $this->nullableId($this->senderCustomerId),
            'sender_account_number' => $this->nullableString($this->senderAccountNumber),
            'sender_phone' => $this->nullableString($this->senderPhone),
            'sender_notify_phone' => $this->nullableString($this->senderNotifyPhone),
            'receiver_customer_id' => $this->nullableId($this->receiverCustomerId),
            'receiver_account_number' => $this->nullableString($this->receiverAccountNumber),
            'receiver_phone' => $this->nullableString($this->receiverPhone),
            'receiver_notify_phone' => $this->nullableString($this->receiverNotifyPhone),
            'type' => $this->nullableString($this->transactionType),
            'subtype' => $this->nullableString($this->transactionSubtype),
            'status' => $this->nullableString($this->transactionStatus),
            'payment_status' => $this->nullableString($this->paymentStatus),
            'flow_status' => $this->nullableString($this->flowStatus),
            'amount' => $this->nullableFloat($this->amount) ?? 0,
            'fee_type' => $this->nullableString($this->feeType),
            'fee_rate' => $this->nullableFloat($this->feeRate),
            'base_fee_amount' => $this->nullableFloat($this->baseFeeAmount),
            'fee_amount' => $this->nullableFloat($this->feeAmount),
            'fee_mode' => $this->nullableString($this->feeMode),
            'collectable_amount' => $this->nullableFloat($this->collectableAmount),
            'paid_amount' => $this->nullableFloat($this->paidAmount),
            'due_amount' => $this->nullableFloat($this->dueAmount),
            'commission_type' => $this->nullableString($this->commissionType),
            'commission_rate' => $this->nullableFloat($this->commissionRate),
            'commission_amount' => $this->nullableFloat($this->commissionAmount),
            'commission_status' => $this->nullableString($this->commissionStatus),
            'commission_receive_mode' => $this->nullableString($this->commissionReceiveModePreview),
            'before_balance' => $this->nullableFloat($this->beforeBalance),
            'after_balance' => $this->nullableFloat($this->afterBalance),
            'requires_manual_action' => (bool) $this->requiresManualAction,
            'manual_action_type' => $this->nullableString($this->manualActionType),
            'cash_status' => $this->nullableString($this->cashStatus),
            'status_reason' => $this->nullableString($this->statusReason),
            'comment' => $this->nullableString($this->comment),
            'customer_note' => $this->nullableString($this->customerNote),
            'admin_note' => $this->nullableString($this->adminNote),
            'service_code' => $this->nullableString($this->serviceCode),
            'platform' => $this->nullableString($this->platform),
            'last_sms_id' => $this->nullableId($this->lastSmsId),
            'last_response_text' => $this->nullableString($this->lastResponseText),
            'last_ussd_text' => $this->nullableString($this->lastUssdText),
            'requested_at' => $this->parseDateTime($this->requestedAt),
            'confirmed_at' => $this->parseDateTime($this->confirmedAt),
            'processing_at' => $this->parseDateTime($this->processingAt),
            'completed_at' => $this->parseDateTime($this->completedAt),
            'failed_at' => $this->parseDateTime($this->failedAt),
            'cancelled_at' => $this->parseDateTime($this->cancelledAt),
            'refunded_at' => $this->parseDateTime($this->refundedAt),
        ];
    }

    private function loadReferenceData(): void
    {
        $this->categories = Category::query()->orderByDesc('is_active')->orderBy('name')->get();
        $this->serviceTypes = ServiceType::query()->orderByDesc('is_active')->orderBy('sort_order')->orderBy('name')->get();
        $this->services = Service::query()->with(['category', 'serviceType'])->orderByDesc('is_active')->orderBy('name')->get();
        $this->customers = Customer::query()->orderBy('name')->get();
        $this->simCards = SimCard::query()->with('device')->orderByDesc('is_active')->orderBy('mobile_number')->get();
        $this->devices = Device::query()->orderBy('device_name')->get();
        $this->smsRecords = Sms::query()->latest()->limit(100)->get();
        $this->parentTransactions = Transaction::query()->latest()->limit(100)->get(['id', 'transaction_id', 'type', 'status', 'amount']);
    }

    private function loadTransactionIntoForm(Transaction $transaction): void
    {
        $this->resetTransactionForm();
        $this->editingTransactionId = $transaction->id;
        $this->parentTransactionId = $transaction->parent_transaction_id ?: '';
        $this->transactionCode = $transaction->transaction_id ?? '';
        $this->categoryId = $transaction->category_id ?: '';
        $this->syncAvailableServiceTypes();
        $this->serviceTypeId = $transaction->service_type_id ?: '';
        $this->syncAvailableServices();
        $this->serviceId = $transaction->service_id ?: '';
        $this->simCardId = $transaction->sim_card_id ?: '';
        $this->deviceId = $transaction->device_id ?: '';
        $this->senderCustomerId = $transaction->sender_customer_id ?: '';
        $this->senderAccountNumber = $transaction->sender_account_number ?? '';
        $this->senderPhone = $transaction->sender_phone ?? '';
        $this->senderNotifyPhone = $transaction->sender_notify_phone ?? '';
        $this->receiverCustomerId = $transaction->receiver_customer_id ?: '';
        $this->receiverAccountNumber = $transaction->receiver_account_number ?? '';
        $this->receiverPhone = $transaction->receiver_phone ?? '';
        $this->receiverNotifyPhone = $transaction->receiver_notify_phone ?? '';
        $this->transactionType = $transaction->type ?? Transaction::TYPE_SERVICE;
        $this->transactionSubtype = $transaction->subtype ?? '';
        $this->transactionStatus = $transaction->status ?? Transaction::STATUS_PENDING;
        $this->paymentStatus = $transaction->payment_status ?? Transaction::PAYMENT_STATUS_UNPAID;
        $this->flowStatus = $transaction->flow_status ?? Transaction::FLOW_STATUS_REQUESTED;
        $this->amount = $transaction->amount ?? 0;
        $this->feeType = $transaction->fee_type ?? '';
        $this->feeRate = $transaction->fee_rate ?? '';
        $this->baseFeeAmount = $transaction->base_fee_amount ?? '';
        $this->feeAmount = $transaction->fee_amount ?? '';
        $this->feeMode = $transaction->fee_mode ?? Transaction::FEE_MODE_AUTO;
        $this->collectableAmount = $transaction->collectable_amount ?? '';
        $this->paidAmount = $transaction->paid_amount ?? '';
        $this->dueAmount = $transaction->due_amount ?? '';
        $this->commissionType = $transaction->commission_type ?? '';
        $this->commissionRate = $transaction->commission_rate ?? '';
        $this->commissionAmount = $transaction->commission_amount ?? '';
        $this->commissionStatus = $transaction->commission_status ?? Transaction::COMMISSION_STATUS_NOT_APPLICABLE;
        $this->beforeBalance = $transaction->before_balance ?? '';
        $this->afterBalance = $transaction->after_balance ?? '';
        $this->requiresManualAction = (bool) $transaction->requires_manual_action;
        $this->manualActionType = $transaction->manual_action_type ?? '';
        $this->cashStatus = $transaction->cash_status ?? Transaction::CASH_STATUS_UNPAID;
        $this->statusReason = $transaction->status_reason ?? '';
        $this->comment = $transaction->comment ?? '';
        $this->customerNote = $transaction->customer_note ?? '';
        $this->adminNote = $transaction->admin_note ?? '';
        $this->serviceCode = $transaction->service_code ?? '';
        $this->platform = $transaction->platform ?? 'admin';
        $this->lastSmsId = $transaction->last_sms_id ?: '';
        $this->lastResponseText = $transaction->last_response_text ?? '';
        $this->lastUssdText = $transaction->last_ussd_text ?? '';
        $this->requestedAt = $this->formatDateTimeLocal($transaction->requested_at);
        $this->confirmedAt = $this->formatDateTimeLocal($transaction->confirmed_at);
        $this->processingAt = $this->formatDateTimeLocal($transaction->processing_at);
        $this->completedAt = $this->formatDateTimeLocal($transaction->completed_at);
        $this->failedAt = $this->formatDateTimeLocal($transaction->failed_at);
        $this->cancelledAt = $this->formatDateTimeLocal($transaction->cancelled_at);
        $this->refundedAt = $this->formatDateTimeLocal($transaction->refunded_at);
        $this->jsonData = $transaction->json_data ? json_encode($transaction->json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '';
        $this->applySelectedServiceDefaults(false);
    }

    private function loadSelectedTransaction(int $transactionId, string $tab = 'summary'): void
    {
        $transaction = Transaction::with([
            'category',
            'serviceType',
            'service',
            'simCard.device',
            'device',
            'senderCustomer',
            'receiverCustomer',
            'lastSms.device',
            'lastSms.simCard',
            'lastSms.service',
            'parentTransaction.service',
            'parentTransaction.serviceType',
            'childTransactions.service',
            'childTransactions.serviceType',
            'attempts.device',
            'attempts.simCard',
            'attempts.messages',
            'attempts.manualActions',
            'attempts.movements.user',
            'attempts.movements.sms',
            'messages',
            'manualActions.requestedBy',
            'manualActions.resolvedBy',
            'movements.user',
            'movements.sms',
            'createdBy',
            'confirmedBy',
            'completedBy',
        ])->find($transactionId);
        if (! $transaction) {
            $this->toast('error', 'Transaction not found.');
            return;
        }
        $this->selectedTransaction = $transaction;
        $this->detailTab = $tab;
        $this->showDetailModal = true;
    }

    private function refreshSelectedIfNeeded(int $transactionId, string $tab = 'summary'): void
    {
        if ($this->selectedTransaction?->id === $transactionId) {
            $this->loadSelectedTransaction($transactionId, $tab);
        }
    }

    private function resetTransactionForm(): void
    {
        $this->reset([
            'editingTransactionId', 'parentTransactionId', 'transactionCode', 'categoryId', 'serviceTypeId', 'serviceId',
            'simCardId', 'deviceId', 'senderCustomerId', 'senderAccountNumber', 'senderPhone', 'senderNotifyPhone',
            'receiverCustomerId', 'receiverAccountNumber', 'receiverPhone', 'receiverNotifyPhone', 'transactionSubtype',
            'feeType', 'feeRate', 'baseFeeAmount', 'feeAmount', 'collectableAmount', 'paidAmount', 'dueAmount',
            'commissionType', 'commissionRate', 'commissionAmount', 'beforeBalance', 'afterBalance', 'manualActionType',
            'statusReason', 'comment', 'customerNote', 'adminNote', 'serviceCode', 'lastSmsId', 'lastResponseText',
            'lastUssdText', 'requestedAt', 'confirmedAt', 'processingAt', 'completedAt', 'failedAt', 'cancelledAt',
            'refundedAt', 'jsonData',
        ]);
        $this->transactionType = Transaction::TYPE_SERVICE;
        $this->transactionStatus = Transaction::STATUS_PENDING;
        $this->paymentStatus = Transaction::PAYMENT_STATUS_UNPAID;
        $this->flowStatus = Transaction::FLOW_STATUS_REQUESTED;
        $this->amount = 0;
        $this->feeMode = Transaction::FEE_MODE_AUTO;
        $this->commissionStatus = Transaction::COMMISSION_STATUS_NOT_APPLICABLE;
        $this->requiresManualAction = false;
        $this->cashStatus = Transaction::CASH_STATUS_UNPAID;
        $this->platform = 'admin';
        $this->serviceFeeEditable = false;
        $this->commissionReceiveModePreview = '';
        $this->availableServiceTypes = collect();
        $this->availableServices = collect();
    }

    private function resetManualActionForm(): void
    {
        $this->manualActionActionType = 'ussd_reply';
        $this->manualActionTitle = '';
        $this->manualActionDescription = '';
        $this->manualActionInputType = 'text';
        $this->manualActionInputOptionsJson = '';
        $this->manualActionJsonData = '';
    }

    private function syncAvailableServiceTypes(): void
    {
        $this->availableServiceTypes = ServiceType::query()
            ->when($this->categoryId, fn (Builder $query) => $query->whereHas('categories', fn (Builder $builder) => $builder->where('categories.id', $this->categoryId)))
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function syncAvailableServices(): void
    {
        $this->availableServices = Service::query()
            ->when($this->categoryId, fn (Builder $query) => $query->where('category_id', $this->categoryId))
            ->when($this->serviceTypeId, fn (Builder $query) => $query->where('service_type_id', $this->serviceTypeId))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();
    }

    private function applySelectedServiceDefaults(bool $refreshTotals = true): void
    {
        $service = $this->serviceId ? $this->services->firstWhere('id', (int) $this->serviceId) : null;
        if (! $service) {
            $this->serviceFeeEditable = false;
            $this->commissionReceiveModePreview = '';
            if ($refreshTotals) {
                $this->refreshFinancialPreview();
            }
            return;
        }
        $this->serviceCode = $service->service_uid ?? $this->serviceCode;
        $this->feeType = $service->fee_type ?? $this->feeType;
        $this->feeRate = $service->fee_rate ?? $this->feeRate;
        $this->feeMode = $service->fee_editable ? Transaction::FEE_MODE_MANUAL : ($this->feeMode ?: Transaction::FEE_MODE_AUTO);
        $this->commissionType = $service->commission_type ?? $this->commissionType;
        $this->commissionRate = $service->commission_rate ?? $this->commissionRate;
        $this->serviceFeeEditable = (bool) $service->fee_editable;
        $this->commissionReceiveModePreview = $service->commission_receive_mode ?? '';
        if ($service->requires_manual_input && ! $this->manualActionType) {
            $this->manualActionType = 'ussd_reply';
        }
        if ($refreshTotals) {
            $this->refreshFinancialPreview();
        }
    }

    private function syncBalanceSnapshot(): void
    {
        if (! $this->categoryId) {
            return;
        }
        $category = $this->categories->firstWhere('id', (int) $this->categoryId);
        if ($category?->is_balancable) {
            $this->beforeBalance = $this->beforeBalance !== '' ? $this->beforeBalance : $category->balance;
            $this->afterBalance = $this->afterBalance !== '' ? $this->afterBalance : $category->balance;
        }
    }

    private function refreshFinancialPreview(): void
    {
        $service = $this->serviceId ? $this->services->firstWhere('id', (int) $this->serviceId) : null;
        $financials = app(CalculateTransactionFinancialsAction::class)->execute([
            'amount' => $this->amount,
            'fee_type' => $this->feeType,
            'fee_rate' => $this->feeRate,
            'base_fee_amount' => $this->baseFeeAmount,
            'fee_amount' => $this->feeAmount,
            'fee_mode' => $this->feeMode,
            'collectable_amount' => $this->collectableAmount,
            'paid_amount' => $this->paidAmount,
            'payment_status' => $this->paymentStatus,
            'commission_type' => $this->commissionType,
            'commission_rate' => $this->commissionRate,
            'commission_amount' => $this->commissionAmount,
            'commission_status' => $this->commissionStatus,
            'status' => $this->transactionStatus,
            'commission_receive_mode' => $this->commissionReceiveModePreview,
        ], $service);
        $this->baseFeeAmount = $financials['base_fee_amount'] ?? '';
        $this->feeAmount = $financials['fee_amount'] ?? '';
        $this->collectableAmount = $financials['collectable_amount'] ?? '';
        $this->paidAmount = $financials['paid_amount'] ?? '';
        $this->dueAmount = $financials['due_amount'] ?? '';
        $this->paymentStatus = $financials['payment_status'] ?? $this->paymentStatus;
        $this->commissionAmount = $financials['commission_amount'] ?? '';
        $this->commissionStatus = $financials['commission_status'] ?? $this->commissionStatus;
        $this->cashStatus = $this->paymentStatus === Transaction::PAYMENT_STATUS_PAID
            ? Transaction::CASH_STATUS_PAID
            : ($this->paymentStatus === Transaction::PAYMENT_STATUS_PARTIAL ? Transaction::CASH_STATUS_PARTIAL : Transaction::CASH_STATUS_UNPAID);
    }

    private function parseDateTime(?string $value): ?Carbon
    {
        return blank($value) ? null : Carbon::parse($value);
    }

    private function formatDateTimeLocal(?Carbon $value): string
    {
        return $value?->format('Y-m-d\TH:i') ?? '';
    }

    private function decodeJsonField(?string $jsonValue, string $field): ?array
    {
        if (blank($jsonValue)) {
            return null;
        }
        $decoded = json_decode($jsonValue, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->addError($field, 'The JSON field contains invalid JSON.');
            return null;
        }
        if (! is_array($decoded)) {
            $this->addError($field, 'The JSON field must contain an object or array.');
            return null;
        }
        return $decoded;
    }

    private function nullableId(mixed $value): ?int
    {
        return blank($value) ? null : (int) $value;
    }

    private function nullableFloat(mixed $value): ?float
    {
        return blank($value) ? null : (float) $value;
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    private function authorizePage(): void
    {
        $user = auth()->user();
        if (! $user || (! $user->can('transaction.view') && ! $user->hasRole('superadmin') && ! $user->hasRole('admin'))) {
            abort(403, 'You are not authorized to access transactions.');
        }
    }

    private function authorizeAction(string $permission, ?string $fallbackPermission = null): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }
        $allowed = $user->can($permission)
            || ($fallbackPermission && $user->can($fallbackPermission))
            || (method_exists($user, 'hasRole') && ($user->hasRole('superadmin') || $user->hasRole('admin')));
        if (! $allowed) {
            $this->toast('error', 'You are not authorized to perform this action.');
        }
        return $allowed;
    }

    private function toast(string $type, string $message): void
    {
        $this->dispatch('toast', ['type' => $type, 'message' => $message]);
    }
}
