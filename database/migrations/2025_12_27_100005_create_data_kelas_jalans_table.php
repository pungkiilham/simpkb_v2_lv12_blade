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
        Schema::create('DataKlsJln', function (Blueprint $table) {
            $table->unsignedBigInteger('kelasjalan_id')->primary();
            $table->string('kelasjalan_code');
            $table->string('kelasjalan_name');
            $table->string('kelasjalan_desc')->nullable();
            $table->integer('muatan_sumbu_terberat')->nullable();
            $table->integer('vehicle_length')->nullable();
            $table->integer('vehicle_height')->nullable();
            $table->integer('vehicle_width')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DataKlsJln');
    }
};
