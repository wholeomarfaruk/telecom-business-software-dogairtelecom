<?php

namespace App\Actions\Transaction;

use App\Events\DeviceMessage;
use App\Models\DeviceCommunication;
use App\Models\Transaction;
use App\Models\TransactionAttempt;
use App\Models\TransactionManualAction;
use App\Models\TransactionMessage;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResolveTransactionManualActionAction
{
    public function __construct(
        private readonly LogTransactionMovementAction $logTransactionMovementAction,
    ) {
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    public function execute(TransactionManualAction $manualAction, string $inputValue, ?User $user = null, array $meta = []): TransactionManualAction
    {
        return DB::transaction(function () use ($manualAction, $inputValue, $user, $meta): TransactionManualAction {
            $transaction = $manualAction->transaction;
            $attempt = $manualAction->attempt ?: $transaction->latestAttempt()->first();

            $manualAction->update([
                'input_value' => $inputValue,
                'status' => TransactionManualAction::STATUS_COMPLETED,
                'resolved_by' => $user?->id,
                'resolved_at' => now(),
                'json_data' => array_merge($manualAction->json_data ?? [], $meta),
            ]);

            if ($attempt) {
                $attempt->update([
                    'requires_manual_action' => false,
                    'manual_action_status' => TransactionAttempt::MANUAL_ACTION_STATUS_COMPLETED,
                    'response_summary' => $attempt->response_summary ?: $inputValue,
                    'status' => TransactionAttempt::STATUS_PROCESSING,
                ]);
            }

            $hasPendingManualActions = $transaction->manualActions()
                ->where('status', TransactionManualAction::STATUS_PENDING)
                ->whereKeyNot($manualAction->id)
                ->exists();

            $transaction->update([
                'requires_manual_action' => $hasPendingManualActions,
                'manual_action_type' => $hasPendingManualActions ? $transaction->manual_action_type : null,
                'flow_status' => $hasPendingManualActions
                    ? Transaction::FLOW_STATUS_AWAITING_MANUAL_ACTION
                    : Transaction::FLOW_STATUS_PROCESSING,
            ]);

            TransactionMessage::create([
                'transaction_id' => $transaction->id,
                'transaction_attempt_id' => $attempt?->id,
                'source' => 'admin',
                'direction' => 'outgoing',
                'message_type' => 'manual_input',
                'message_body' => $inputValue,
                'meta' => [
                    'manual_action_id' => $manualAction->id,
                    'resolved_by' => $user?->id,
                ],
            ]);

            if ($transaction->device_id) {
                $payload = [
                    'action' => 'transaction.manual_action.response',
                    'transaction_row_id' => $transaction->id,
                    'transaction_id' => $transaction->transaction_id,
                    'manual_action_id' => $manualAction->id,
                    'attempt_no' => $attempt?->attempt_no,
                    'value' => $inputValue,
                ];

                event(new DeviceMessage($transaction->device_id, $payload));

                DeviceCommunication::create([
                    'request_id' => (string) Str::uuid(),
                    'device_id' => $transaction->device_id,
                    'transaction_id' => $transaction->id,
                    'type' => 'manual_action_response',
                    'direction' => 'server_to_device',
                    'request_payload' => $payload,
                    'status' => 'sent',
                    'sent_at' => now(),
                    'json_data' => [
                        'manual_action_id' => $manualAction->id,
                    ],
                ]);
            }

            $this->logTransactionMovementAction->execute($transaction, [
                'transaction_attempt_id' => $attempt?->id,
                'action' => 'manual_action_completed',
                'title' => $manualAction->title,
                'message' => "Manual reply sent: {$inputValue}",
                'old_status' => $transaction->status,
                'new_status' => $transaction->status,
                'cash_status' => $transaction->cash_status,
                'cash_amount' => $transaction->collectable_amount,
                'meta' => [
                    'manual_action_id' => $manualAction->id,
                    'input_value' => $inputValue,
                ],
            ], $user);

            return $manualAction->fresh(['transaction', 'attempt', 'resolvedBy']);
        });
    }
}
