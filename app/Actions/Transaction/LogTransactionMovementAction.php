<?php

namespace App\Actions\Transaction;

use App\Models\Transaction;
use App\Models\TransactionMovement;
use App\Models\User;

class LogTransactionMovementAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(Transaction $transaction, array $data, ?User $user = null): TransactionMovement
    {
        return $transaction->movements()->create([
            'transaction_attempt_id' => $data['transaction_attempt_id'] ?? null,
            'user_id' => $data['user_id'] ?? $user?->id,
            'sms_id' => $data['sms_id'] ?? null,
            'panel' => $data['panel'] ?? 'admin',
            'actor_role' => $data['actor_role'] ?? $user?->roleName(),
            'actor_name' => $data['actor_name'] ?? $user?->name,
            'action' => $data['action'] ?? 'updated',
            'title' => $data['title'] ?? 'Transaction updated',
            'message' => $data['message'] ?? null,
            'old_status' => $data['old_status'] ?? null,
            'new_status' => $data['new_status'] ?? null,
            'cash_status' => $data['cash_status'] ?? null,
            'cash_amount' => $data['cash_amount'] ?? null,
            'meta' => $data['meta'] ?? null,
            'action_time' => $data['action_time'] ?? now(),
        ]);
    }
}
