<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'category_id',
        'service_type_id',
        'name',
        'service_uid',
        'ussd',
        'pin',
        'json_instruction',
        'is_active',
        'is_hidden',
        'json_data',
    ];

    protected $casts = [
        'json_instruction' => 'array',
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
}
