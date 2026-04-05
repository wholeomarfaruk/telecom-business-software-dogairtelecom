<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransactionAttempt extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SUCCESS = 'success';

    public const STATUS_FAILED = 'failed';

    public const STATUS_CANCELLED = 'cancelled';

    public const MANUAL_ACTION_STATUS_PENDING = 'pending';

    public const MANUAL_ACTION_STATUS_COMPLETED = 'completed';

    public const MANUAL_ACTION_STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'transaction_id',
        'attempt_no',
        'device_id',
        'sim_card_id',
        'status',
        'response_summary',
        'fail_reason',
        'requires_manual_action',
        'manual_action_status',
        'started_at',
        'ended_at',
        'json_data',
    ];

    protected $casts = [
        'requires_manual_action' => 'boolean',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'json_data' => 'array',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function simCard(): BelongsTo
    {
        return $this->belongsTo(SimCard::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(TransactionMovement::class)->orderByDesc('action_time')->orderByDesc('id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TransactionMessage::class)->latest();
    }

    public function manualActions(): HasMany
    {
        return $this->hasMany(TransactionManualAction::class)->latest();
    }
}
