<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimService extends Model
{
    protected $fillable = [
        'sim_card_id',
        'service_id',
        'priority',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function simCard()
    {
        return $this->belongsTo(SimCard::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
