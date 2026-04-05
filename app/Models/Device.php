<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
class Device extends Authenticatable
{
    use HasFactory, SoftDeletes;
    use HasApiTokens;

    protected $table = 'devices';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'device_name',
        'device_uid',
        'device_model',
        'device_brand',
        'os_version',
        'app_version',
        'status',
        'is_online',
        'last_ip',
        'last_seen_at',
        'api_token',
        'secret_key',
        'approved_at',
        'rejected_at',
        'blocked_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_online' => 'boolean',
        'last_seen_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'blocked_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'secret_key',
        'token',
    ];

    /**
     * Status Constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_ACTIVE = 'active';
    const STATUS_REJECTED = 'rejected';
    const STATUS_BLOCKED = 'blocked';

    /**
     * Check if device is pending approval
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if device is approved
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Check if device is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Check if device is blocked
     */
    public function isBlocked(): bool
    {
        return $this->status === self::STATUS_BLOCKED;
    }

    /**
     * Check if device is online
     */
    public function isOnline(): bool
    {
        return $this->is_online === true;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_ACTIVE => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_BLOCKED => 'dark',
            default => 'secondary',
        };
    }

    /**
     * Get online status badge
     */
    public function getOnlineBadgeAttribute(): string
    {
        return $this->is_online ? 'success' : 'secondary';
    }

    /**
     * Approve device - generates secret key and sets status
     */
    public function approve(): void
    {
        $this->status = self::STATUS_ACTIVE;
        $this->api_token = $this->generateApiToken();
        $this->secret_key = $this->generateSecretKey();
        $this->approved_at = now();
        $this->save();
    }

    /**
     * Reject device
     */
    public function reject(): void
    {
        $this->status = self::STATUS_REJECTED;
        $this->rejected_at = now();
        $this->save();
    }

    /**
     * Block device
     */
    public function block(): void
    {
        $this->status = self::STATUS_BLOCKED;
        $this->blocked_at = now();
        $this->save();
    }

    /**
     * Generate a random API token for the device
     */
    private function generateApiToken(): string
    {
        return bin2hex(random_bytes(32)); // 64 character hex string
    }

    /**
     * Generate a random secret key for the device
     */
    private function generateSecretKey(): string
    {
        return bin2hex(random_bytes(32)); // 64 character hex string
    }

    /**
     * Update last seen timestamp and IP
     */
    public function updateLastSeen(string $ip): void
    {
        $this->last_ip = $ip;
        $this->last_seen_at = now();
        $this->save();
    }

    /**
     * Set device as online
     */
    public function setOnline(): void
    {
        $this->is_online = true;
        $this->save();
    }

    /**
     * Set device as offline
     */
    public function setOffline(): void
    {
        $this->is_online = false;
        $this->save();
    }

    public function simCards()
    {
        return $this->hasMany(SimCard::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function transactionAttempts()
    {
        return $this->hasMany(TransactionAttempt::class);
    }

    public function communications()
    {
        return $this->hasMany(DeviceCommunication::class);
    }
}
