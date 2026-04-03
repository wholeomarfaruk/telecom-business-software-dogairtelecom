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
        Schema::create('customer_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('service_type_id')->nullable();
            $table->string('name')->nullable();
            $table->text('value')->nullable();
            $table->string('image')->nullable();
            $table->string('document')->nullable();
            $table->text('note')->nullable();
            $table->json('json_data')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('customer_id')
                ->references('id')
                ->on('customers')
                ->onDelete('cascade');
            $table->foreign('service_type_id')
                ->references('id')
                ->on('service_types')
                ->onDelete('set null');
            // Indexes
            $table->index('customer_id');
            $table->index('service_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_data');
    }
};
