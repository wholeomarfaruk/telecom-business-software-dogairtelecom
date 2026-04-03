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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
              // Basic Info
            $table->string('name')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone')->index();
            $table->string('country_code', 10)->default('+88');

            // Profile
            $table->string('address')->nullable();
            $table->string('image')->nullable();

            // Wallet
            $table->decimal('balance', 15, 2)->default(0.00);

            // Notes & Extra
            $table->text('note')->nullable();
            $table->json('json_data')->nullable();
            $table->json('documents')->nullable();
            // Optional control fields (recommended)
            $table->string('status')->default('active'); // active, blocked
            $table->string('kyc_status')->nullable(); // pending, verified

            // Tracking
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('last_login_at')->nullable();

            $table->timestamps();

            // Indexes (important for performance)
            $table->index(['phone', 'country_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
