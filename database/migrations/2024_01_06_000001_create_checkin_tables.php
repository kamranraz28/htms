<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('reservation_room_id')->constrained('reservation_rooms')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('guest_id')->constrained('guests')->cascadeOnDelete();
            $table->timestamp('actual_check_in')->nullable();
            $table->boolean('id_card_verified')->default(false);
            $table->json('document_photos')->nullable();
            $table->boolean('key_card_issued')->default(false);
            $table->string('key_card_number', 50)->nullable();
            $table->boolean('registration_signed')->default(false);
            $table->string('registration_pdf')->nullable();
            $table->foreignId('check_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('check_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('reservation_room_id')->constrained('reservation_rooms')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('guest_id')->constrained('guests')->cascadeOnDelete();
            $table->timestamp('actual_check_out')->nullable();
            $table->boolean('is_early')->default(false);
            $table->boolean('is_late')->default(false);
            $table->decimal('early_checkout_fee', 12, 2)->default(0);
            $table->decimal('late_checkout_fee', 12, 2)->default(0);
            $table->boolean('key_card_returned')->default(false);
            $table->boolean('documents_returned')->default(false);
            $table->foreignId('check_out_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('check_outs');
        Schema::dropIfExists('check_ins');
    }
};
