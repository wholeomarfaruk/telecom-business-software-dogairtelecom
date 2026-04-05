<?php

namespace App\Actions\Transaction;

use App\Events\DeviceMessage;
use App\Models\DeviceCommunication;
use App\Models\Transaction;
use App\Models\TransactionAttempt;
use App\Models\TransactionMessage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DispatchTransactionToDeviceAction
{
    public function __construct(
        private readonly StartTransactionAttemptAction $startTransactionAttemptAction,
        private readonly LogTransactionMovementAction $logTransactionMovementAction,
    ) {
    }

    public function execute(Transaction $transaction, ?User $user = null): TransactionAttempt
    {
        if (! $transaction->device_id) {
            throw new \RuntimeException('Please select a device before sending the transaction.');
        }

        return DB::transaction(function () use ($transaction, $user): TransactionAttempt {
            $attempt = $transaction->latestAttempt()->first();

            if (! $attempt || in_array($attempt->status, [
                TransactionAttempt::STATUS_SUCCESS,
                TransactionAttempt::STATUS_FAILED,
                TransactionAttempt::STATUS_CANCELLED,
            ], true)) {
                $attempt = $this->startTransactionAttemptAction->execute($transaction, $user);
            }

            $attempt->update([
                'status' => TransactionAttempt::STATUS_PROCESSING,
                'started_at' => $attempt->started_at ?? now(),
            ]);

            $transaction->update([
                'status' => Transaction::STATUS_PROCESSING,
                'flow_status' => Transaction::FLOW_STATUS_PROCESSING,
                'processing_at' => $transaction->processing_at ?? now(),
            ]);

            $payload = [
                'action' => 'transaction.process',
                'transaction_row_id' => $transaction->id,
                'transaction_id' => $transaction->transaction_id,
                'attempt_no' => $attempt->attempt_no,
                'service_id' => $transaction->service_id,
                'service_uid' => $transaction->service?->service_uid,
                'category_id' => $transaction->category_id,
                'service_type_id' => $transaction->service_type_id,
                'amount' => (float) $transaction->amount,
                'sender_phone' => $transaction->sender_phone,
                'receiver_phone' => $transaction->receiver_phone,
                'sender_account_number' => $transaction->sender_account_number,
                'receiver_account_number' => $transaction->receiver_account_number,
                'service_code' => $transaction->service_code,
                'platform' => $transaction->platform,
                'json_data' => $transaction->json_data,
            ];

            TransactionMessage::create([
                'transaction_id' => $transaction->id,
                'transaction_attempt_id' => $attempt->id,
                'source' => 'device',
                'direction' => 'outgoing',
                'message_type' => 'dispatch_payload',
                'message_body' => json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                'meta' => [
                    'device_id' => $transaction->device_id,
                    'sim_card_id' => $transaction->sim_card_id,
                ],
            ]);

            DeviceCommunication::create([
                'request_id' => (string) Str::uuid(),
                'device_id' => $transaction->device_id,
                'transaction_id' => $transaction->id,
                'type' => 'transaction_dispatch',
                'direction' => 'server_to_device',
                'request_payload' => $payload,
                'status' => 'sent',
                'sent_at' => now(),
                'json_data' => [
                    'attempt_no' => $attempt->attempt_no,
                ],
            ]);

            event(new DeviceMessage($transaction->device_id, $payload));

            $this->logTransactionMovementAction->execute($transaction, [
                'transaction_attempt_id' => $attempt->id,
                'action' => 'sent_to_device',
                'title' => 'Request sent to device',
                'message' => 'Transaction payload was dispatched to the selected device.',
                'old_status' => $transaction->status,
                'new_status' => Transaction::STATUS_PROCESSING,
                'cash_status' => $transaction->cash_status,
                'cash_amount' => $transaction->collectable_amount,
                'meta' => [
                    'device_id' => $transaction->device_id,
                    'attempt_no' => $attempt->attempt_no,
                ],
            ], $user);

            return $attempt->fresh();
        });
    }
}
