<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sms extends Model
{
    protected $fillable = [
        'sms_uid',
        'transaction_id',
        'device_id',
        'sim_card_id',
        'service_id',
        'from_number',
        'receiver_number',
        'msg',
        'sms_type',
        'message_status',
        'received_at',
        'sent_at',
        'parsed_at',
        'is_read',
        'is_matched',
        'provider_message_id',
        'raw_payload',
        'parsed_data',
        'notes',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'sent_at' => 'datetime',
        'parsed_at' => 'datetime',
        'is_read' => 'boolean',
        'is_matched' => 'boolean',
        'raw_payload' => 'array',
        'parsed_data' => 'array',
    ];

    // Relationships
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function simCard()
    {
        return $this->belongsTo(SimCard::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function lastLinkedTransactions()
    {
        return $this->hasMany(Transaction::class, 'last_sms_id');
    }

    public function movements()
    {
        return $this->hasMany(TransactionMovement::class);
    }
}
