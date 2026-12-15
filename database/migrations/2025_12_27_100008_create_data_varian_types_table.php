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
        Schema::create('DataVarianType', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_varian_type_id')->primary();
            $table->unsignedBigInteger('vehicle_brand_id');
            $table->string('vehicle_varian_type_code');
            $table->string('vehicle_varian_type_name');
            $table->string('vehicle_varian_type_desc')->nullable();

            // Foreign key
            $table->foreign('vehicle_brand_id', 'data_varian_types_vehicle_brand_id_foreign')
                  ->references('vehicle_brand_id')
                  ->on('DataBrand')
                  ->onDelete('cascade');

            $table->index('vehicle_brand_id', 'data_varian_types_vehicle_brand_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DataVarianType');
    }
};
