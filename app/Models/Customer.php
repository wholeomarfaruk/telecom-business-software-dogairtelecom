<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'country_code',
        'address',
        'image',
        'balance',
        'note',
        'status',
        'kyc_status',
        'created_by',
        'last_login_at',
        'json_data',
        'documents',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'json_data' => 'array',
        'documents' => 'array',
        'last_login_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function customerData()
    {
        return $this->hasMany(CustomerData::class);
    }

    public function sentTransactions()
    {
        return $this->hasMany(Transaction::class, 'sender_customer_id');
    }

    public function receivedTransactions()
    {
        return $this->hasMany(Transaction::class, 'receiver_customer_id');
    }

    /**
     * Accessors & Mutators
     */
    public function getImageUrlAttribute()
    {
        return file_path($this->image);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeBlocked($query)
    {
        return $query->where('status', 'blocked');
    }

    public function scopeVerified($query)
    {
        return $query->where('kyc_status', 'verified');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($subQuery) use ($search) {
            $subQuery->where('name', 'LIKE', '%' . $search . '%')
                ->orWhere('email', 'LIKE', '%' . $search . '%')
                ->orWhere('phone', 'LIKE', '%' . $search . '%');
        });
    }
}
