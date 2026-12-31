<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_category_id')->constrained('service_categories')->cascadeOnUpdate();
            $table->string('customer_name');
            $table->string('whatsapp', 25);
            $table->string('device_brand')->nullable();
            $table->string('device_model')->nullable();
            $table->text('complaint');
            $table->enum('service_method', ['pickup', 'dropoff'])->default('pickup');
            $table->text('pickup_address')->nullable();
            $table->date('scheduled_date');
            $table->string('scheduled_slot', 60);
            $table->enum('status', ['received', 'inspected', 'waiting_part', 'completed', 'delivered'])->default('received');
            $table->text('technician_notes')->nullable();
            $table->date('warranty_expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_bookings');
    }
};
