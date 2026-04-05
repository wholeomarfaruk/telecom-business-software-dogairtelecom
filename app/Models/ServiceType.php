<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_service_types', 'service_type_id', 'category_id')

            ->withTimestamps();
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function customerData()
    {
        return $this->hasMany(CustomerData::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
