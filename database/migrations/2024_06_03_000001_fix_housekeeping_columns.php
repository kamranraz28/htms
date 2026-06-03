<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('housekeeping_tasks', 'description')) {
                $table->text('description')->nullable()->after('priority');
            }
        });

        Schema::table('laundry_items', function (Blueprint $table) {
            if (! Schema::hasColumn('laundry_items', 'notes')) {
                $table->text('notes')->nullable()->after('total_charge');
            }
        });
    }

    public function down(): void
    {
        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('laundry_items', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};
