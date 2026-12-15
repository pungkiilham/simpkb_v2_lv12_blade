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
        Schema::create('ms_menu', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable()->comment('ID parent menu untuk child menu');
            $table->string('name', 100)->comment('Nama menu yang ditampilkan');
            $table->text('icon')->nullable()->comment('SVG path untuk icon menu');
            $table->string('url', 255)->nullable()->comment('URL/route untuk menu');
            $table->integer('order')->default(0)->comment('Urutan menu untuk sorting');
            $table->boolean('is_parent')->default(false)->comment('Apakah menu ini parent (header group)');
            $table->boolean('active')->default(true)->comment('Status aktif menu');
            $table->timestamps();
            
            // Foreign key untuk parent_id (self-referencing)
            $table->foreign('parent_id')->references('id')->on('ms_menu')->onDelete('cascade');
            
            // Index untuk performa
            $table->index('parent_id');
            $table->index('order');
            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_menu');
    }
};
