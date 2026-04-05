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
        Schema::create('transaction_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete();
            $table->foreignId('transaction_attempt_id')->nullable()->constrained('transaction_attempts')->nullOnDelete();
            $table->string('source');
            $table->string('direction')->nullable();
            $table->string('message_type');
            $table->longText('message_body')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['source', 'message_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_messages');
    }
};
