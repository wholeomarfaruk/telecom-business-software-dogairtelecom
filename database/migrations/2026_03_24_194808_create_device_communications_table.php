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
        Schema::create('device_communications', function (Blueprint $table) {
            $table->id();

            // Core identity
            $table->string('request_id')->unique();
            $table->unsignedBigInteger('device_id');

            // 🔥 Transaction link
            $table->unsignedBigInteger('transaction_id')->nullable();

            // Message info
            $table->string('type');
            $table->enum('direction', ['server_to_device', 'device_to_server']);

            // Payloads (FULL DATA)
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();

            // Status tracking
            $table->enum('status', [
                'pending',
                'sent',
                'delivered',
                'received',
                'processing',
                'completed',
                'failed',
                'timeout'
            ])->default('pending');

            // Timing
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('replied_at')->nullable();

            // Debug / retry
            $table->integer('retry_count')->default(0);
            $table->text('error_message')->nullable();
            //extra data for debugging
            $table->json('json_data')->nullable();

            $table->timestamps();

            // Indexes
            $table->index('device_id');
            $table->index('transaction_id');
            $table->index('status');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_communications');
    }
};
