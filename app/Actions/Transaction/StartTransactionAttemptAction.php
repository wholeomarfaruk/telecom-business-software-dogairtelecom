<?php

namespace App\Actions\Transaction;

use App\Models\Transaction;
use App\Models\TransactionAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StartTransactionAttemptAction
{
    public function __construct(
        private readonly LogTransactionMovementAction $logTransactionMovementAction,
    ) {
    }

    public function execute(Transaction $transaction, ?User $user = null): TransactionAttempt
    {
        return DB::transaction(function () use ($transaction, $user): TransactionAttempt {
            $latestAttempt = $transaction->latestAttempt()->first();

            if (
                $latestAttempt
                && $latestAttempt->ended_at === null
                && in_array($latestAttempt->status, [TransactionAttempt::STATUS_PENDING, TransactionAttempt::STATUS_PROCESSING], true)
            ) {
                $latestAttempt->update([
                    'status' => TransactionAttempt::STATUS_FAILED,
                    'fail_reason' => $latestAttempt->fail_reason ?: 'Superseded by a new attempt.',
                    'ended_at' => now(),
                ]);
            }

            $nextAttemptNo = (int) max($transaction->current_attempt_no, (int) $transaction->attempts()->max('attempt_no')) + 1;

            $attempt = $transaction->attempts()->create([
                'attempt_no' => $nextAttemptNo,
                'device_id' => $transaction->device_id,
                'sim_card_id' => $transaction->sim_card_id,
                'status' => TransactionAttempt::STATUS_PENDING,
                'started_at' => now(),
                'requires_manual_action' => false,
            ]);

            $transaction->update([
                'current_attempt_no' => $attempt->attempt_no,
                'status' => Transaction::STATUS_PROCESSING,
                'flow_status' => Transaction::FLOW_STATUS_PROCESSING,
                'processing_at' => $transaction->processing_at ?? now(),
                'requires_manual_action' => false,
                'manual_action_type' => null,
            ]);

            $this->logTransactionMovementAction->execute($transaction, [
                'transaction_attempt_id' => $attempt->id,
                'action' => 'attempt_started',
                'title' => "Attempt #{$attempt->attempt_no} started",
                'message' => 'A new transaction attempt was created for processing.',
                'old_status' => $latestAttempt?->status,
                'new_status' => $attempt->status,
                'cash_status' => $transaction->cash_status,
                'cash_amount' => $transaction->collectable_amount,
                'meta' => [
                    'attempt_no' => $attempt->attempt_no,
                    'device_id' => $attempt->device_id,
                    'sim_card_id' => $attempt->sim_card_id,
                ],
            ], $user);

            return $attempt;
        });
    }
}
