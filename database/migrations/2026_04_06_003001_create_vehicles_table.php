<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_number')->unique();
            $table->string('vehicle_type'); // motorcycle, car, truck, etc
            $table->string('plate_number')->unique();
            $table->string('driver_name');
            $table->string('driver_phone');
            $table->enum('status', ['available', 'in_use', 'maintenance'])->default('available');
            $table->decimal('capacity_kg', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
