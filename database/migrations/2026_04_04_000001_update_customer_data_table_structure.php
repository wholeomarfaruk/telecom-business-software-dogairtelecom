<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('customer_data')) {
            return;
        }

        Schema::table('customer_data', function (Blueprint $table) {
            if (! Schema::hasColumn('customer_data', 'service_type_id')) {
                $table->unsignedBigInteger('service_type_id')->nullable();
            }

            if (! Schema::hasColumn('customer_data', 'image')) {
                $table->string('image')->nullable();
            }

            if (! Schema::hasColumn('customer_data', 'document')) {
                $table->string('document')->nullable();
            }

            if (! Schema::hasColumn('customer_data', 'json_data')) {
                $table->json('json_data')->nullable();
            }
        });

        Schema::table('customer_data', function (Blueprint $table) {
            if (
                Schema::hasColumn('customer_data', 'service_type_id')
                && Schema::hasTable('service_types')
                && ! $this->foreignKeyExists('customer_data', 'customer_data_service_type_id_foreign')
            ) {
                $table->foreign('service_type_id')
                    ->references('id')
                    ->on('service_types')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('customer_data')) {
            return;
        }

        Schema::table('customer_data', function (Blueprint $table) {
            if ($this->foreignKeyExists('customer_data', 'customer_data_service_type_id_foreign')) {
                $table->dropForeign(['service_type_id']);
            }
        });

        Schema::table('customer_data', function (Blueprint $table) {
            $columns = ['service_type_id', 'image', 'document', 'json_data'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('customer_data', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    private function foreignKeyExists(string $table, string $constraintName): bool
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            return DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('CONSTRAINT_NAME', $constraintName)
                ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
                ->exists();
        }

        return false;
    }
};
