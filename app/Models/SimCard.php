<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimCard extends Model
{
        protected $fillable = [
        'device_id',
        'slot_number',
        'mobile_number',
        'operator',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class, 'device_id');
    }

    public function simServices()
    {
        return $this->hasMany(SimService::class);
    }

    public function activeServices()
    {
        return $this->simServices()->with('service');
    }

    public function getActiveServicesCountAttribute()
    {
        return $this->activeServices()->count();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function transactionAttempts()
    {
        return $this->hasMany(TransactionAttempt::class);
    }
}
