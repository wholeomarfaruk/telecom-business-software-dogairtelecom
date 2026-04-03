<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryServiceType extends Model
{
    protected $fillable = [
        'category_id',
        'service_type_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class);
    }
}
