<?php

namespace App\Actions\Transaction;

use App\Models\Transaction;
use App\Models\TransactionAttempt;
use App\Models\TransactionManualAction;
use App\Models\TransactionMessage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RequestTransactionManualActionAction
{
    public function __construct(
        private readonly StartTransactionAttemptAction $startTransactionAttemptAction,
        private readonly LogTransactionMovementAction $logTransactionMovementAction,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(Transaction $transaction, array $data, ?User $user = null): TransactionManualAction
    {
        return DB::transaction(function () use ($transaction, $data, $user): TransactionManualAction {
            $attempt = $transaction->latestAttempt()->first();

            if (! $attempt) {
                $attempt = $this->startTransactionAttemptAction->execute($transaction, $user);
            }

            $manualAction = $transaction->manualActions()->create([
                'transaction_attempt_id' => $attempt->id,
                'action_type' => trim((string) ($data['action_type'] ?? 'ussd_reply')),
                'title' => trim((string) ($data['title'] ?? 'Manual action required')),
                'description' => $data['description'] ?: null,
                'input_type' => trim((string) ($data['input_type'] ?? 'text')),
                'input_options' => $data['input_options'] ?? null,
                'status' => TransactionManualAction::STATUS_PENDING,
                'requested_by' => $user?->id,
                'requested_at' => now(),
                'json_data' => $data['json_data'] ?? null,
            ]);

            $attempt->update([
                'requires_manual_action' => true,
                'manual_action_status' => TransactionAttempt::MANUAL_ACTION_STATUS_PENDING,
                'status' => TransactionAttempt::STATUS_PROCESSING,
            ]);

            $transaction->update([
                'status' => Transaction::STATUS_PROCESSING,
                'flow_status' => Transaction::FLOW_STATUS_AWAITING_MANUAL_ACTION,
                'requires_manual_action' => true,
                'manual_action_type' => $manualAction->action_type,
            ]);

            TransactionMessage::create([
                'transaction_id' => $transaction->id,
                'transaction_attempt_id' => $attempt->id,
                'source' => $data['source'] ?? 'device',
                'direction' => 'incoming',
                'message_type' => 'manual_prompt',
                'message_body' => $manualAction->description ?: $manualAction->title,
                'meta' => [
                    'manual_action_id' => $manualAction->id,
                    'input_type' => $manualAction->input_type,
                    'input_options' => $manualAction->input_options,
                ],
            ]);

            $this->logTransactionMovementAction->execute($transaction, [
                'transaction_attempt_id' => $attempt->id,
                'action' => 'manual_action_requested',
                'title' => $manualAction->title,
                'message' => $manualAction->description,
                'old_status' => $transaction->status,
                'new_status' => Transaction::STATUS_PROCESSING,
                'cash_status' => $transaction->cash_status,
                'cash_amount' => $transaction->collectable_amount,
                'meta' => [
                    'manual_action_id' => $manualAction->id,
                    'input_type' => $manualAction->input_type,
                    'input_options' => $manualAction->input_options,
                ],
            ], $user);

            return $manualAction->fresh(['attempt', 'requestedBy']);
        });
    }
}
