<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['housekeeping_tasks', 'housekeeping_checklists', 'housekeeping_inspections', 'laundry_items', 'linen_items', 'linen_transactions'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                if (! Schema::hasColumn($table, 'updated_by')) {
                    $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()->after('created_by');
                }
            });
        }
    }

    public function down(): void
    {
        $tables = ['housekeeping_tasks', 'housekeeping_checklists', 'housekeeping_inspections', 'laundry_items', 'linen_items', 'linen_transactions'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $t) use ($table) {
                if (Schema::hasColumn($table, 'updated_by')) {
                    $t->dropForeign(["{$table}_updated_by_foreign"]);
                    $t->dropColumn('updated_by');
                }
            });
        }
    }
};
