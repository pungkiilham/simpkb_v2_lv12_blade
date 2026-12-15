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
        Schema::create('DataIssuance', function (Blueprint $table) {
            $table->unsignedBigInteger('issuance_id')->primary();
            $table->string('issuance_code');
            $table->string('issuance_name');
            $table->string('issuance_desc')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DataIssuance');
    }
};
