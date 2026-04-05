<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceCommunication extends Model
{
    protected $fillable = [
        'request_id',
        'device_id',
        'transaction_id',
        'type',
        'direction',
        'request_payload',
        'response_payload',
        'status',
        'sent_at',
        'received_at',
        'replied_at',
        'retry_count',
        'error_message',
        'json_data',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'response_payload' => 'array',
        'json_data' => 'array',
        'sent_at' => 'datetime',
        'received_at' => 'datetime',
        'replied_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
