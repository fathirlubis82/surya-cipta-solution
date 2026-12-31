<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon_name')->default('build');
            $table->string('short_description');
            $table->json('symptoms');
            $table->unsignedInteger('min_price');
            $table->unsignedInteger('max_price');
            $table->unsignedTinyInteger('warranty_max_months')->default(12);
            $table->string('warranty_label')->default('Garansi s/d 1 Tahun');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
