<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionManualAction extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'transaction_id',
        'transaction_attempt_id',
        'action_type',
        'title',
        'description',
        'input_type',
        'input_options',
        'input_value',
        'status',
        'requested_by',
        'resolved_by',
        'requested_at',
        'resolved_at',
        'json_data',
    ];

    protected $casts = [
        'input_options' => 'array',
        'requested_at' => 'datetime',
        'resolved_at' => 'datetime',
        'json_data' => 'array',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(TransactionAttempt::class, 'transaction_attempt_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
