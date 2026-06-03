<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('night_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->date('audit_date');
            $table->string('status', 20)->default('open');
            $table->foreignId('opened_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->decimal('total_revenue', 14, 2)->default(0);
            $table->integer('total_occupancy')->default(0);
            $table->integer('total_rooms')->default(0);
            $table->integer('occupied_rooms')->default(0);
            $table->integer('vacant_rooms')->default(0);
            $table->integer('house_use_rooms')->default(0);
            $table->integer('out_of_order_rooms')->default(0);
            $table->integer('total_no_shows')->default(0);
            $table->integer('total_cancellations')->default(0);
            $table->json('financial_summary')->nullable();
            $table->json('reports_generated')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('night_audits');
    }
};
