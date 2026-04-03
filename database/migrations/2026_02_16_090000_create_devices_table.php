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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            
            // Device Identification
            $table->string('device_name')->nullable();
            $table->string('device_uid')->unique()->index();
            $table->string('device_model')->nullable();
            $table->string('device_brand')->nullable();
            $table->string('os_version')->nullable();
            $table->string('app_version')->nullable();
            
            // Status Management
            $table->string('status')->default('pending')->index(); // ['pending', 'active', 'rejected', 'blocked']
            
            // Connection Info
            $table->boolean('is_online')->default(true);
            $table->string('last_ip', 45)->nullable();
            $table->timestamp('last_seen_at')->nullable();
            
            // Security
            $table->string('api_token')->nullable()->unique();
            $table->string('secret_key')->nullable();
            
            // Approval Tracking
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('blocked_at')->nullable();
            
            // Audit
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
