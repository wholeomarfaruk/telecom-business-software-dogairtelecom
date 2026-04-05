<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = ['name', 'slug', 'description', 'is_active', 'balance', 'is_balancable', 'logo'];

 

    public function services()
    {
        return $this->hasMany(Service::class);
    }
    public function serviceTypes()
    {
        return $this->belongsToMany(ServiceType::class, 'category_service_types')
            
            ->withTimestamps(); // If your pivot has created_at/updated_at
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    protected $casts = [
        'is_active' => 'boolean',
        'balance' => 'decimal:2',
        'is_balancable' => 'boolean',
    ];
}
