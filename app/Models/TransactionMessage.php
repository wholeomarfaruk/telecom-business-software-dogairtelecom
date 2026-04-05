<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionMessage extends Model
{
    protected $fillable = [
        'transaction_id',
        'transaction_attempt_id',
        'source',
        'direction',
        'message_type',
        'message_body',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(TransactionAttempt::class, 'transaction_attempt_id');
    }
}
