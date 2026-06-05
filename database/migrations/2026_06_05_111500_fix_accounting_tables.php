<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->renameColumn('account_name', 'name');
        });

        Schema::table('budgets', function (Blueprint $table) {
            $table->string('budget_type', 30)->default('operational');
            $table->string('status', 20)->default('draft');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->renameColumn('name', 'account_name');
        });

        Schema::table('budgets', function (Blueprint $table) {
            $table->dropColumn(['budget_type', 'status']);
            $table->dropForeign(['updated_by']);
            $table->dropColumn('updated_by');
        });
    }
};
