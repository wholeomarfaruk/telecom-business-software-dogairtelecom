<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category_id',
        'service_type_id',
        'name',
        'logo',
        'service_uid',
        'ussd',
        'pin',
        'fee_type',
        'fee_rate',
        'fee_editable',
        'commission_type',
        'commission_rate',
        'auto_apply_commission',
        'commission_receive_mode',
        'json_instruction',
        'requires_manual_input',
        'is_active',
        'is_hidden',
        'json_data',
    ];

    protected $casts = [
        'json_instruction' => 'array',
        'fee_rate' => 'decimal:4',
        'fee_editable' => 'boolean',
        'commission_rate' => 'decimal:4',
        'auto_apply_commission' => 'boolean',
        'requires_manual_input' => 'boolean',
        'is_active' => 'boolean',
        'is_hidden' => 'boolean',
        'json_data' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function simAssignments()
    {
        return $this->hasMany(SimService::class);
    }

    public function devices()
    {
        return $this->belongsToMany(Device::class, 'sim_services', 'service_id', 'device_id')
                    ->withPivot('sim_id')
                    ->withTimestamps();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
