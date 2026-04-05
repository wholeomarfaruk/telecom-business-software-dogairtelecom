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
        Schema::create('transaction_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('transaction_attempt_id')->nullable()->constrained('transaction_attempts')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('sms_id')->nullable()->constrained('sms')->nullOnDelete();
            $table->string('panel');
            $table->string('actor_role')->nullable();
            $table->string('actor_name')->nullable();
            $table->string('action');
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();
            $table->string('cash_status')->nullable();
            $table->decimal('cash_amount', 15, 2)->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('action_time')->useCurrent();
            $table->timestamps();

            $table->index(['transaction_id', 'action_time']);
            $table->index(['action', 'panel']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_movements');
    }
};
