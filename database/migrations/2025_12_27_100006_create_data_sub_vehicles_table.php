<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('DataSubVehicle', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_sub_id')->primary();
            $table->unsignedBigInteger('vehicle_type_id');
            $table->string('vehicle_sub_code');
            $table->string('vehicle_sub_name');
            $table->string('vehicle_sub_desc')->nullable();

            $table->foreign('vehicle_type_id')
                ->references('vehicle_type_id')
                ->on('DataVehicleType')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DataSubVehicle');
    }
};
