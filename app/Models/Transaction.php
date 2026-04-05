<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    public const TYPE_SERVICE = 'service';

    public const TYPE_COMMISSION = 'commission';

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_SUCCESS = 'success';

    public const STATUS_FAILED = 'failed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_REFUNDED = 'refunded';

    public const PAYMENT_STATUS_UNPAID = 'unpaid';

    public const PAYMENT_STATUS_PARTIAL = 'partial';

    public const PAYMENT_STATUS_PAID = 'paid';

    public const PAYMENT_STATUS_REFUNDED = 'refunded';

    public const FLOW_STATUS_REQUESTED = 'requested';

    public const FLOW_STATUS_CONFIRMED = 'confirmed';

    public const FLOW_STATUS_PROCESSING = 'processing';

    public const FLOW_STATUS_AWAITING_MANUAL_ACTION = 'awaiting_manual_action';

    public const FLOW_STATUS_COMPLETED = 'completed';

    public const FLOW_STATUS_FAILED = 'failed';

    public const FLOW_STATUS_CANCELLED = 'cancelled';

    public const FLOW_STATUS_REFUNDED = 'refunded';

    public const CASH_STATUS_UNPAID = 'unpaid';

    public const CASH_STATUS_PARTIAL = 'partial';

    public const CASH_STATUS_PAID = 'paid';

    public const CASH_STATUS_NOT_APPLICABLE = 'not_applicable';

    public const FEE_TYPE_FLAT = 'flat';

    public const FEE_TYPE_PERCENTAGE = 'percentage';

    public const FEE_TYPE_MANUAL = 'manual';

    public const FEE_MODE_AUTO = 'auto';

    public const FEE_MODE_MANUAL = 'manual';

    public const COMMISSION_STATUS_PENDING = 'pending';

    public const COMMISSION_STATUS_RECEIVED = 'received';

    public const COMMISSION_STATUS_NOT_APPLICABLE = 'not_applicable';

    public const COMMISSION_RECEIVE_MODE_INLINE = 'inline';

    public const COMMISSION_RECEIVE_MODE_DEFERRED = 'deferred';

    protected $fillable = [
        'parent_transaction_id',
        'transaction_id',
        'category_id',
        'service_type_id',
        'service_id',
        'sim_card_id',
        'device_id',
        'sender_customer_id',
        'sender_account_number',
        'sender_phone',
        'sender_notify_phone',
        'receiver_customer_id',
        'receiver_account_number',
        'receiver_phone',
        'receiver_notify_phone',
        'type',
        'subtype',
        'status',
        'payment_status',
        'flow_status',
        'amount',
        'fee_type',
        'fee_rate',
        'base_fee_amount',
        'fee_amount',
        'fee_mode',
        'collectable_amount',
        'paid_amount',
        'due_amount',
        'commission_type',
        'commission_rate',
        'commission_amount',
        'commission_status',
        'commission_received_at',
        'before_balance',
        'after_balance',
        'current_attempt_no',
        'requires_manual_action',
        'manual_action_type',
        'cash_status',
        'status_reason',
        'comment',
        'customer_note',
        'admin_note',
        'service_code',
        'platform',
        'last_sms_id',
        'last_response_text',
        'last_ussd_text',
        'requested_at',
        'confirmed_at',
        'processing_at',
        'completed_at',
        'failed_at',
        'cancelled_at',
        'refunded_at',
        'created_by',
        'confirmed_by',
        'completed_by',
        'json_data',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee_rate' => 'decimal:4',
        'base_fee_amount' => 'decimal:2',
        'fee_amount' => 'decimal:2',
        'collectable_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'commission_rate' => 'decimal:4',
        'commission_amount' => 'decimal:2',
        'before_balance' => 'decimal:2',
        'after_balance' => 'decimal:2',
        'requires_manual_action' => 'boolean',
        'commission_received_at' => 'datetime',
        'requested_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'processing_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'refunded_at' => 'datetime',
        'json_data' => 'array',
    ];

    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_CONFIRMED,
            self::STATUS_PROCESSING,
            self::STATUS_SUCCESS,
            self::STATUS_FAILED,
            self::STATUS_CANCELLED,
            self::STATUS_REFUNDED,
        ];
    }

    public static function paymentStatuses(): array
    {
        return [
            self::PAYMENT_STATUS_UNPAID,
            self::PAYMENT_STATUS_PARTIAL,
            self::PAYMENT_STATUS_PAID,
            self::PAYMENT_STATUS_REFUNDED,
        ];
    }

    public static function flowStatuses(): array
    {
        return [
            self::FLOW_STATUS_REQUESTED,
            self::FLOW_STATUS_CONFIRMED,
            self::FLOW_STATUS_PROCESSING,
            self::FLOW_STATUS_AWAITING_MANUAL_ACTION,
            self::FLOW_STATUS_COMPLETED,
            self::FLOW_STATUS_FAILED,
            self::FLOW_STATUS_CANCELLED,
            self::FLOW_STATUS_REFUNDED,
        ];
    }

    public static function cashStatuses(): array
    {
        return [
            self::CASH_STATUS_UNPAID,
            self::CASH_STATUS_PARTIAL,
            self::CASH_STATUS_PAID,
            self::CASH_STATUS_NOT_APPLICABLE,
        ];
    }

    public static function feeTypes(): array
    {
        return [
            self::FEE_TYPE_FLAT,
            self::FEE_TYPE_PERCENTAGE,
            self::FEE_TYPE_MANUAL,
        ];
    }

    public static function feeModes(): array
    {
        return [
            self::FEE_MODE_AUTO,
            self::FEE_MODE_MANUAL,
        ];
    }

    public static function commissionStatuses(): array
    {
        return [
            self::COMMISSION_STATUS_PENDING,
            self::COMMISSION_STATUS_RECEIVED,
            self::COMMISSION_STATUS_NOT_APPLICABLE,
        ];
    }

    public static function receiveModes(): array
    {
        return [
            self::COMMISSION_RECEIVE_MODE_INLINE,
            self::COMMISSION_RECEIVE_MODE_DEFERRED,
        ];
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($search): void {
            $builder->where('transaction_id', 'like', '%'.$search.'%')
                ->orWhere('sender_phone', 'like', '%'.$search.'%')
                ->orWhere('receiver_phone', 'like', '%'.$search.'%')
                ->orWhere('amount', 'like', '%'.$search.'%')
                ->orWhere('status', 'like', '%'.$search.'%')
                ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', '%'.$search.'%'))
                ->orWhereHas('serviceType', fn (Builder $serviceType) => $serviceType->where('name', 'like', '%'.$search.'%'))
                ->orWhereHas('service', fn (Builder $service) => $service->where('name', 'like', '%'.$search.'%'));
        });
    }

    public function parentTransaction(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_transaction_id');
    }

    public function childTransactions(): HasMany
    {
        return $this->hasMany(self::class, 'parent_transaction_id')->latest();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function simCard(): BelongsTo
    {
        return $this->belongsTo(SimCard::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function senderCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'sender_customer_id');
    }

    public function receiverCustomer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'receiver_customer_id');
    }

    public function lastSms(): BelongsTo
    {
        return $this->belongsTo(Sms::class, 'last_sms_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(TransactionMovement::class)->orderByDesc('action_time')->orderByDesc('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(TransactionAttempt::class)->orderByDesc('attempt_no');
    }

    public function latestAttempt(): HasOne
    {
        return $this->hasOne(TransactionAttempt::class)->ofMany('attempt_no', 'max');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TransactionMessage::class)->latest();
    }

    public function manualActions(): HasMany
    {
        return $this->hasMany(TransactionManualAction::class)->latest();
    }
    
}
