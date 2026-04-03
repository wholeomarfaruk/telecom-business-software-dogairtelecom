<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerData extends Model
{
    protected $table = 'customer_data';

    protected $fillable = [
        'customer_id',
        'service_type_id',
        'name',
        'value',
        'image',
        'document',
        'note',
        'json_data',
    ];

    protected $casts = [
        'json_data' => 'array',
    ];

    /**
     * Relationships
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }

    /**
     * Accessors
     */
    public function getImageUrlAttribute()
    {
        return file_path($this->image);
    }

    public function getDocumentUrlAttribute()
    {
        return file_path($this->document);
    }

    /**
     * Methods
     */
    public function getServiceTypeNameAttribute()
    {
        return $this->serviceType?->name ?? 'N/A';
    }
}
