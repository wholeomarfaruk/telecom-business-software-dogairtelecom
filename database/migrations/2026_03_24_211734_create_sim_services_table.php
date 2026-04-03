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
        Schema::create('sim_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sim_card_id');
            $table->unsignedBigInteger('service_id')->unique();
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(1);

            $table->json('settings')->nullable(); // custom override per sim
            $table->timestamps();

            //forein key constraints
            $table->foreign('sim_card_id')->references('id')->on('sim_cards')->onDelete('cascade');
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sim_services');
    }
};
