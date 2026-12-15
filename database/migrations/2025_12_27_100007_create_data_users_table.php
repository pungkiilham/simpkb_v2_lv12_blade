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
        Schema::create('DataUser', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->unsignedBigInteger('job_type_id')->nullable();
            $table->string('job_type_code')->nullable();
            $table->string('job_type_name')->nullable();
            $table->unsignedBigInteger('job_id')->nullable();
            $table->string('job_code')->nullable();
            $table->string('job_name')->nullable();
            $table->string('identity_number')->nullable();
            $table->string('full_name');
            $table->string('pangkat')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('address')->nullable();
            $table->integer('sign_active')->nullable();
            $table->longText('sign1')->nullable();
            $table->longText('sign2')->nullable();
            $table->longText('sign3')->nullable();
            $table->text('job_active')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('DataUser');
    }
};
