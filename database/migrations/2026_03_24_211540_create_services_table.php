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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('service_type_id')->nullable();
            $table->string('name'); // Bkash Cashout
            $table->string('logo')->nullable();
            $table->string('service_uid')->unique(); // bkash_cashout
            $table->string('ussd')->nullable(); // *247#
            $table->string('pin')->nullable();

            $table->json('json_instruction')->nullable();

            $table->boolean('requires_manual_input')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_hidden')->default(false); // for backound services not shown to users like balance checker
            $table->json('json_data')->nullable(); // for any extra data needed for the service
            $table->timestamps();

            $table->index('category_id');
            $table->index('service_uid');
            $table->foreign('service_type_id')->references('id')->on('service_types')->onDelete('set null');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
