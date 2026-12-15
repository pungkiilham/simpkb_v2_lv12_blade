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
        Schema::create('role_menu', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('role_id')->comment('Foreign key ke table roles');
            $table->unsignedBigInteger('menu_id')->comment('Foreign key ke table ms_menu');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('menu_id')->references('id')->on('ms_menu')->onDelete('cascade');
            
            // Unique constraint - satu role tidak bisa punya menu yang sama 2x
            $table->unique(['role_id', 'menu_id']);
            
            // Index untuk performa
            $table->index('role_id');
            $table->index('menu_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_menu');
    }
};
