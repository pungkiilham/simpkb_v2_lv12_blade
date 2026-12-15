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
        Schema::create('VarianData', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_varian_id')->primary();
            $table->unsignedBigInteger('vehicle_varian_type_id');
            $table->string('vehicle_varian_code');
            $table->string('vehicle_varian_name');
            $table->string('vehicle_varian_desc')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('VarianData');
    }
};
