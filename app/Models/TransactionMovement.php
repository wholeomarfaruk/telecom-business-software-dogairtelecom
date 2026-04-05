<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionMovement extends Model
{
    protected $fillable = [
        'transaction_id',
        'transaction_attempt_id',
        'user_id',
        'sms_id',
        'panel',
        'actor_role',
        'actor_name',
        'action',
        'title',
        'message',
        'old_status',
        'new_status',
        'cash_status',
        'cash_amount',
        'meta',
        'action_time',
    ];

    protected $casts = [
        'cash_amount' => 'decimal:2',
        'meta' => 'array',
        'action_time' => 'datetime',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(TransactionAttempt::class, 'transaction_attempt_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sms(): BelongsTo
    {
        return $this->belongsTo(Sms::class);
    }
}
