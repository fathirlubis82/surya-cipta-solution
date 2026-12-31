<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained('service_bookings')->cascadeOnDelete();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->boolean('checklist_casing')->default(true);
            $table->boolean('checklist_power_cable')->default(true);
            $table->boolean('checklist_buttons_panel')->default(true);
            $table->boolean('checklist_accessories')->default(true);
            $table->text('initial_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('device_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('service_bookings')->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('caption')->nullable();
            $table->timestamp('captured_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_photos');
        Schema::dropIfExists('device_conditions');
    }
};
