<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->string('transaction_id')->nullable()->unique();

            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('service_type_id')->nullable()->constrained('service_types')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->foreignId('sim_card_id')->nullable()->constrained('sim_cards')->nullOnDelete();
            $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();

            $table->foreignId('sender_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('sender_account_number')->nullable();
            $table->string('sender_phone', 30)->nullable();
            $table->string('sender_notify_phone', 30)->nullable();

            $table->foreignId('receiver_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('receiver_account_number')->nullable();
            $table->string('receiver_phone', 30)->nullable();
            $table->string('receiver_notify_phone', 30)->nullable();

            $table->string('type')->default('service');
            $table->string('subtype')->nullable();
            $table->string('status')->default('pending');
            $table->string('payment_status')->nullable();
            $table->string('flow_status')->nullable();

            $table->decimal('amount', 15, 2)->default(0);
            $table->string('fee_type')->nullable();
            $table->decimal('fee_rate', 12, 4)->nullable();
            $table->decimal('base_fee_amount', 15, 2)->nullable();
            $table->decimal('fee_amount', 15, 2)->nullable();
            $table->string('fee_mode')->nullable();
            $table->decimal('collectable_amount', 15, 2)->nullable();
            $table->decimal('paid_amount', 15, 2)->nullable();
            $table->decimal('due_amount', 15, 2)->nullable();

            $table->string('commission_type')->nullable();
            $table->decimal('commission_rate', 12, 4)->nullable();
            $table->decimal('commission_amount', 15, 2)->nullable();
            $table->string('commission_status')->nullable();
            $table->timestamp('commission_received_at')->nullable();

            $table->decimal('before_balance', 15, 2)->nullable();
            $table->decimal('after_balance', 15, 2)->nullable();

            $table->unsignedInteger('current_attempt_no')->default(0);
            $table->boolean('requires_manual_action')->default(false);
            $table->string('manual_action_type')->nullable();

            $table->string('cash_status')->nullable();
            $table->text('status_reason')->nullable();
            $table->text('comment')->nullable();
            $table->text('customer_note')->nullable();
            $table->text('admin_note')->nullable();
            $table->string('service_code')->nullable();
            $table->string('platform')->nullable();

            $table->foreignId('last_sms_id')->nullable()->constrained('sms')->nullOnDelete();
            $table->text('last_response_text')->nullable();
            $table->text('last_ussd_text')->nullable();

            $table->timestamp('requested_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('processing_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('refunded_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->json('json_data')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['payment_status', 'flow_status']);
            $table->index(['category_id', 'service_type_id', 'service_id']);
            $table->index(['sender_phone', 'receiver_phone']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
