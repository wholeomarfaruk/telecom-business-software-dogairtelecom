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
        Schema::create('sms', function (Blueprint $table) {
            $table->id();
            $table->string('sms_uid')->unique();
            $table->unsignedBigInteger('transaction_id')->nullable()->index();
            $table->unsignedBigInteger('device_id')->nullable();
            $table->unsignedBigInteger('sim_card_id')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->string('from_number');
            $table->string('receiver_number');
            $table->text('msg');
            $table->enum('sms_type', ['incoming', 'outgoing', 'system']);
            $table->enum('message_status', ['pending', 'received', 'sent', 'failed', 'parsed', 'ignored']);
            $table->timestamp('received_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('parsed_at')->nullable();
            $table->boolean('is_read')->default(false);
            $table->boolean('is_matched')->default(false);
            $table->string('provider_message_id')->nullable();
            $table->json('raw_payload')->nullable();
            $table->json('parsed_data')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Foreign keys with null on delete
            $table->foreign('device_id')->references('id')->on('devices')->nullOnDelete();
            $table->foreign('sim_card_id')->references('id')->on('sim_cards')->nullOnDelete();
            $table->foreign('service_id')->references('id')->on('services')->nullOnDelete();
            // Assuming transaction table exists, uncomment when ready
            // $table->foreign('transaction_id')->references('id')->on('transactions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms');
    }
};
