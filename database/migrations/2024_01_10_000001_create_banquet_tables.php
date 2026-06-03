<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banquet_halls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name');
            $table->string('code', 50)->nullable();
            $table->text('description')->nullable();
            $table->integer('capacity')->default(0);
            $table->integer('seating_capacity')->nullable();
            $table->integer('buffet_capacity')->nullable();
            $table->integer('theatre_capacity')->nullable();
            $table->integer('classroom_capacity')->nullable();
            $table->integer('u_shape_capacity')->nullable();
            $table->string('dimensions')->nullable();
            $table->string('floor')->nullable();
            $table->json('amenities')->nullable();
            $table->json('images')->nullable();
            $table->decimal('rental_price_half_day', 12, 2)->default(0);
            $table->decimal('rental_price_full_day', 12, 2)->default(0);
            $table->decimal('deposit_required', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('event_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('hall_id')->constrained('banquet_halls')->cascadeOnDelete();
            $table->foreignId('event_type_id')->nullable()->constrained('event_types')->nullOnDelete();
            $table->foreignId('guest_id')->constrained('guests')->cascadeOnDelete();
            $table->string('booking_number', 50)->unique();
            $table->string('event_name');
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->time('setup_time')->nullable();
            $table->integer('expected_guests')->default(0);
            $table->integer('confirmed_guests')->default(0);
            $table->boolean('catering_required')->default(false);
            $table->string('catering_type')->nullable();
            $table->decimal('catering_cost', 14, 2)->default(0);
            $table->boolean('decoration_required')->default(false);
            $table->string('decoration_type')->nullable();
            $table->decimal('decoration_cost', 14, 2)->default(0);
            $table->boolean('entertainment_required')->default(false);
            $table->string('entertainment_type')->nullable();
            $table->decimal('entertainment_cost', 14, 2)->default(0);
            $table->boolean('equipment_required')->default(false);
            $table->json('equipment_list')->nullable();
            $table->decimal('equipment_cost', 14, 2)->default(0);
            $table->decimal('rental_cost_half_day', 12, 2)->default(0);
            $table->decimal('rental_cost_full_day', 12, 2)->default(0);
            $table->decimal('total_rental', 14, 2)->default(0);
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('vat_amount', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('balance', 14, 2)->default(0);
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('status', 20)->default('inquiry');
            $table->text('special_requirements')->nullable();
            $table->text('internal_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('event_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('name');
            $table->string('type', 30);
            $table->text('description')->nullable();
            $table->integer('quantity')->default(1);
            $table->integer('available')->default(1);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('event_resource_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_booking_id')->constrained('event_bookings')->cascadeOnDelete();
            $table->foreignId('resource_id')->constrained('event_resources')->cascadeOnDelete();
            $table->integer('quantity')->default(1);
            $table->timestamp('allocated_from')->nullable();
            $table->timestamp('allocated_to')->nullable();
            $table->decimal('cost', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_resource_allocations');
        Schema::dropIfExists('event_resources');
        Schema::dropIfExists('event_bookings');
        Schema::dropIfExists('event_types');
        Schema::dropIfExists('banquet_halls');
    }
};
