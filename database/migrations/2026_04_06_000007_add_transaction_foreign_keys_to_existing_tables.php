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
        if (Schema::hasTable('sms') && Schema::hasColumn('sms', 'transaction_id')) {
            Schema::table('sms', function (Blueprint $table) {
                if (! $this->foreignKeyExists('sms', 'sms_transaction_id_foreign')) {
                    $table->foreign('transaction_id')
                        ->references('id')
                        ->on('transactions')
                        ->nullOnDelete();
                }
            });
        }

        if (Schema::hasTable('device_communications') && Schema::hasColumn('device_communications', 'transaction_id')) {
            Schema::table('device_communications', function (Blueprint $table) {
                if (! $this->foreignKeyExists('device_communications', 'device_communications_transaction_id_foreign')) {
                    $table->foreign('transaction_id')
                        ->references('id')
                        ->on('transactions')
                        ->nullOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('device_communications') && $this->foreignKeyExists('device_communications', 'device_communications_transaction_id_foreign')) {
            Schema::table('device_communications', function (Blueprint $table) {
                $table->dropForeign(['transaction_id']);
            });
        }

        if (Schema::hasTable('sms') && $this->foreignKeyExists('sms', 'sms_transaction_id_foreign')) {
            Schema::table('sms', function (Blueprint $table) {
                $table->dropForeign(['transaction_id']);
            });
        }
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
