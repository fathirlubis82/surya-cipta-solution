<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_code', 30)->unique();
            $table->foreignId('booking_id')->constrained('service_bookings')->cascadeOnDelete();
            $table->string('part_name');
            $table->string('supplier');
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('purchase_price')->default(0);
            $table->unsignedBigInteger('selling_price')->default(0);
            $table->enum('status', ['ordered', 'in_transit', 'arrived', 'installed'])->default('ordered');
            $table->date('estimated_arrival')->nullable();
            $table->timestamps();
        });

        Schema::create('sparepart_stocks', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 40)->unique();
            $table->string('part_name');
            $table->string('category');
            $table->unsignedInteger('stock_qty')->default(0);
            $table->unsignedInteger('min_stock_threshold')->default(3);
            $table->unsignedBigInteger('unit_cost')->default(0);
            $table->unsignedBigInteger('unit_price')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart_stocks');
        Schema::dropIfExists('sparepart_orders');
    }
};
