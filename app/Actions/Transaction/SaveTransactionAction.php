<?php

namespace App\Actions\Transaction;

use App\Models\Category;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionAttempt;
use App\Models\TransactionMessage;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaveTransactionAction
{
    public function __construct(
        private readonly CalculateTransactionFinancialsAction $calculateTransactionFinancialsAction,
        private readonly LogTransactionMovementAction $logTransactionMovementAction,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, ?Transaction $transaction = null, ?User $user = null): Transaction
    {
        return DB::transaction(function () use ($data, $transaction, $user): Transaction {
            $isCreating = ! $transaction?->exists;
            $transaction ??= new Transaction();
            $oldStatus = $transaction->status;
            $oldResponse = $transaction->last_response_text;
            $oldUssd = $transaction->last_ussd_text;

            /** @var Service|null $service */
            $service = isset($data['service_id']) && $data['service_id']
                ? Service::find($data['service_id'])
                : $transaction->service;

            /** @var Category|null $category */
            $category = isset($data['category_id']) && $data['category_id']
                ? Category::find($data['category_id'])
                : $transaction->category;

            $financials = $this->calculateTransactionFinancialsAction->execute(
                data: $data,
                service: $service,
            );

            $payload = array_merge(
                Arr::only($data, [
                    'parent_transaction_id',
                    'transaction_id',
                    'category_id',
                    'service_type_id',
                    'service_id',
                    'sim_card_id',
                    'device_id',
                    'sender_customer_id',
                    'sender_account_number',
                    'sender_phone',
                    'sender_notify_phone',
                    'receiver_customer_id',
                    'receiver_account_number',
                    'receiver_phone',
                    'receiver_notify_phone',
                    'type',
                    'subtype',
                    'status',
                    'flow_status',
                    'fee_type',
                    'fee_rate',
                    'fee_mode',
                    'commission_type',
                    'commission_rate',
                    'commission_status',
                    'before_balance',
                    'after_balance',
                    'requires_manual_action',
                    'manual_action_type',
                    'cash_status',
                    'status_reason',
                    'comment',
                    'customer_note',
                    'admin_note',
                    'service_code',
                    'platform',
                    'last_sms_id',
                    'last_response_text',
                    'last_ussd_text',
                    'requested_at',
                    'confirmed_at',
                    'processing_at',
                    'completed_at',
                    'failed_at',
                    'cancelled_at',
                    'refunded_at',
                    'json_data',
                ]),
                $financials,
            );

            $payload['transaction_id'] = $payload['transaction_id'] ?: ($transaction->transaction_id ?: $this->generateTransactionId());
            $payload['type'] = $payload['type'] ?: ($transaction->type ?: Transaction::TYPE_SERVICE);
            $payload['status'] = $payload['status'] ?: ($transaction->status ?: Transaction::STATUS_PENDING);
            $payload['flow_status'] = $payload['flow_status'] ?: ($transaction->flow_status ?: Transaction::FLOW_STATUS_REQUESTED);
            $payload['cash_status'] = $payload['cash_status'] ?: $this->resolveCashStatus($financials['payment_status']);
            $payload['service_code'] = $payload['service_code'] ?: $service?->service_uid;
            $payload['subtype'] = $payload['subtype'] ?: $service?->serviceType?->name;
            $payload['requires_manual_action'] = (bool) ($payload['requires_manual_action'] ?? false);

            if ($category?->is_balancable) {
                $snapshotBalance = $category->balance;
                $payload['before_balance'] = $payload['before_balance'] ?? $snapshotBalance;
                $payload['after_balance'] = $payload['after_balance'] ?? $snapshotBalance;
            }

            if ($isCreating) {
                $payload['created_by'] = $payload['created_by'] ?? $user?->id;
                $payload['requested_at'] = $payload['requested_at'] ?? now();
            }

            $this->applyStatusTimestamps($payload, $transaction, $user);

            $transaction->fill($payload);
            $transaction->save();

            $attempt = $this->syncAttempt($transaction);
            $transaction->loadMissing(['service', 'serviceType', 'category']);

            $this->syncResponseMessages($transaction, $oldResponse, $oldUssd, $attempt);

            $this->logTransactionMovementAction->execute($transaction, [
                'transaction_attempt_id' => $attempt?->id,
                'action' => $isCreating ? 'created' : ($oldStatus !== $transaction->status ? 'status_changed' : 'updated'),
                'title' => $isCreating
                    ? 'Transaction created'
                    : ($oldStatus !== $transaction->status ? 'Transaction status updated' : 'Transaction updated'),
                'message' => $this->buildMovementMessage($transaction, $isCreating),
                'old_status' => $oldStatus,
                'new_status' => $transaction->status,
                'cash_status' => $transaction->cash_status,
                'cash_amount' => $transaction->collectable_amount,
                'meta' => [
                    'transaction_id' => $transaction->transaction_id,
                    'service' => $transaction->service?->name,
                    'service_type' => $transaction->serviceType?->name,
                    'category' => $transaction->category?->name,
                ],
            ], $user);

            return $transaction->fresh([
                'category',
                'serviceType',
                'service',
                'simCard',
                'device',
                'senderCustomer',
                'receiverCustomer',
                'lastSms',
                'latestAttempt',
            ]);
        });
    }

    private function syncAttempt(Transaction $transaction): ?TransactionAttempt
    {
        $attempt = $transaction->latestAttempt()->first();

        if (! $attempt) {
            $attempt = $transaction->attempts()->create([
                'attempt_no' => 1,
                'device_id' => $transaction->device_id,
                'sim_card_id' => $transaction->sim_card_id,
                'status' => $this->resolveAttemptStatus($transaction->status),
                'response_summary' => $transaction->last_response_text,
                'fail_reason' => $transaction->status === Transaction::STATUS_FAILED ? $transaction->status_reason : null,
                'requires_manual_action' => $transaction->requires_manual_action,
                'manual_action_status' => $transaction->requires_manual_action ? TransactionAttempt::MANUAL_ACTION_STATUS_PENDING : null,
                'started_at' => $transaction->requested_at ?? now(),
                'ended_at' => $this->attemptEndedAt($transaction),
                'json_data' => $transaction->json_data,
            ]);

            $transaction->forceFill(['current_attempt_no' => 1])->saveQuietly();

            return $attempt;
        }

        $attempt->fill([
            'device_id' => $transaction->device_id,
            'sim_card_id' => $transaction->sim_card_id,
            'status' => $this->resolveAttemptStatus($transaction->status),
            'response_summary' => $transaction->last_response_text,
            'fail_reason' => $transaction->status === Transaction::STATUS_FAILED ? $transaction->status_reason : null,
            'requires_manual_action' => $transaction->requires_manual_action,
            'manual_action_status' => $transaction->requires_manual_action ? TransactionAttempt::MANUAL_ACTION_STATUS_PENDING : $attempt->manual_action_status,
            'started_at' => $attempt->started_at ?? $transaction->requested_at ?? now(),
            'ended_at' => $this->attemptEndedAt($transaction),
            'json_data' => $transaction->json_data,
        ]);
        $attempt->save();

        if ($transaction->current_attempt_no !== $attempt->attempt_no) {
            $transaction->forceFill(['current_attempt_no' => $attempt->attempt_no])->saveQuietly();
        }

        return $attempt;
    }

    private function syncResponseMessages(
        Transaction $transaction,
        ?string $oldResponse,
        ?string $oldUssd,
        ?TransactionAttempt $attempt,
    ): void {
        if ($transaction->last_response_text && $transaction->last_response_text !== $oldResponse) {
            TransactionMessage::create([
                'transaction_id' => $transaction->id,
                'transaction_attempt_id' => $attempt?->id,
                'source' => 'system',
                'direction' => 'incoming',
                'message_type' => 'response',
                'message_body' => $transaction->last_response_text,
                'meta' => ['field' => 'last_response_text'],
            ]);
        }

        if ($transaction->last_ussd_text && $transaction->last_ussd_text !== $oldUssd) {
            TransactionMessage::create([
                'transaction_id' => $transaction->id,
                'transaction_attempt_id' => $attempt?->id,
                'source' => 'ussd',
                'direction' => 'incoming',
                'message_type' => 'ussd_page',
                'message_body' => $transaction->last_ussd_text,
                'meta' => ['field' => 'last_ussd_text'],
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function applyStatusTimestamps(array &$payload, Transaction $transaction, ?User $user): void
    {
        $status = $payload['status'];

        if ($status === Transaction::STATUS_CONFIRMED && blank($payload['confirmed_at'])) {
            $payload['confirmed_at'] = now();
            $payload['confirmed_by'] = $payload['confirmed_by'] ?? $transaction->confirmed_by ?? $user?->id;
        }

        if ($status === Transaction::STATUS_PROCESSING && blank($payload['processing_at'])) {
            $payload['processing_at'] = now();
        }

        if ($status === Transaction::STATUS_SUCCESS) {
            $payload['completed_at'] = $payload['completed_at'] ?? $transaction->completed_at ?? now();
            $payload['completed_by'] = $payload['completed_by'] ?? $transaction->completed_by ?? $user?->id;

            if (
                ($payload['commission_status'] ?? null) === Transaction::COMMISSION_STATUS_RECEIVED
                && blank($payload['commission_received_at'])
            ) {
                $payload['commission_received_at'] = now();
            }
        }

        if ($status === Transaction::STATUS_FAILED && blank($payload['failed_at'])) {
            $payload['failed_at'] = now();
        }

        if ($status === Transaction::STATUS_CANCELLED && blank($payload['cancelled_at'])) {
            $payload['cancelled_at'] = now();
        }

        if ($status === Transaction::STATUS_REFUNDED && blank($payload['refunded_at'])) {
            $payload['refunded_at'] = now();
        }
    }

    private function resolveAttemptStatus(?string $status): string
    {
        return match ($status) {
            Transaction::STATUS_SUCCESS => TransactionAttempt::STATUS_SUCCESS,
            Transaction::STATUS_FAILED => TransactionAttempt::STATUS_FAILED,
            Transaction::STATUS_CANCELLED,
            Transaction::STATUS_REFUNDED => TransactionAttempt::STATUS_CANCELLED,
            Transaction::STATUS_PROCESSING => TransactionAttempt::STATUS_PROCESSING,
            default => TransactionAttempt::STATUS_PENDING,
        };
    }

    private function attemptEndedAt(Transaction $transaction): ?Carbon
    {
        return match ($transaction->status) {
            Transaction::STATUS_SUCCESS => $transaction->completed_at ?? now(),
            Transaction::STATUS_FAILED => $transaction->failed_at ?? now(),
            Transaction::STATUS_CANCELLED => $transaction->cancelled_at ?? now(),
            Transaction::STATUS_REFUNDED => $transaction->refunded_at ?? now(),
            default => null,
        };
    }

    private function resolveCashStatus(?string $paymentStatus): string
    {
        return match ($paymentStatus) {
            Transaction::PAYMENT_STATUS_PAID => Transaction::CASH_STATUS_PAID,
            Transaction::PAYMENT_STATUS_PARTIAL => Transaction::CASH_STATUS_PARTIAL,
            default => Transaction::CASH_STATUS_UNPAID,
        };
    }

    private function buildMovementMessage(Transaction $transaction, bool $isCreating): string
    {
        $serviceName = $transaction->service?->name ?? 'N/A';
        $amount = number_format((float) $transaction->amount, 2);

        if ($isCreating) {
            return "Service: {$serviceName}, amount: {$amount}.";
        }

        return "Transaction {$transaction->transaction_id} saved with status {$transaction->status}.";
    }

    private function generateTransactionId(): string
    {
        do {
            $candidate = 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(8));
        } while (Transaction::where('transaction_id', $candidate)->exists());

        return $candidate;
    }
}
