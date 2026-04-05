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
        Schema::table('services', function (Blueprint $table) {
            if (! Schema::hasColumn('services', 'fee_type')) {
                $table->string('fee_type')->nullable()->after('pin');
            }

            if (! Schema::hasColumn('services', 'fee_rate')) {
                $table->decimal('fee_rate', 12, 4)->nullable()->after('fee_type');
            }

            if (! Schema::hasColumn('services', 'fee_editable')) {
                $table->boolean('fee_editable')->default(true)->after('fee_rate');
            }

            if (! Schema::hasColumn('services', 'commission_type')) {
                $table->string('commission_type')->nullable()->after('fee_editable');
            }

            if (! Schema::hasColumn('services', 'commission_rate')) {
                $table->decimal('commission_rate', 12, 4)->nullable()->after('commission_type');
            }

            if (! Schema::hasColumn('services', 'auto_apply_commission')) {
                $table->boolean('auto_apply_commission')->default(false)->after('commission_rate');
            }

            if (! Schema::hasColumn('services', 'commission_receive_mode')) {
                $table->string('commission_receive_mode')->nullable()->after('auto_apply_commission');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $columns = [
                'fee_type',
                'fee_rate',
                'fee_editable',
                'commission_type',
                'commission_rate',
                'auto_apply_commission',
                'commission_receive_mode',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('services', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
