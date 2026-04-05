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
        Schema::create('transaction_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->unsignedInteger('attempt_no');
            $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();
            $table->foreignId('sim_card_id')->nullable()->constrained('sim_cards')->nullOnDelete();
            $table->string('status')->default('pending');
            $table->text('response_summary')->nullable();
            $table->text('fail_reason')->nullable();
            $table->boolean('requires_manual_action')->default(false);
            $table->string('manual_action_status')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->json('json_data')->nullable();
            $table->timestamps();

            $table->unique(['transaction_id', 'attempt_no']);
            $table->index(['status', 'started_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_attempts');
    }
};
