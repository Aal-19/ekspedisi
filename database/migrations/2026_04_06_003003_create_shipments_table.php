<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('shipment_number')->unique();
            $table->datetime('shipment_date');
            $table->string('origin_city');
            $table->string('destination_city');
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->onDelete('set null');
            $table->enum('status', ['pending', 'in_transit', 'arrived', 'delivered', 'returned'])->default('pending');
            $table->decimal('total_weight', 8, 2);
            $table->decimal('shipping_cost', 10, 2);
            $table->datetime('estimated_delivery')->nullable();
            $table->datetime('actual_delivery')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
