<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name', 200);
                $table->string('role_id', 200);
                $table->tinyInteger('visible')->default(1);
                $table->tinyInteger('active')->default(1);
                $table->tinyInteger('view')->default(1);
                // 'create/update/delete' is not a valid column name without wrapping; replace with normalized names
                $table->tinyInteger('can_create')->default(1);
                $table->tinyInteger('can_update')->default(1);
                $table->tinyInteger('can_delete')->default(1);
                $table->tinyInteger('export_csv')->default(1);
                $table->tinyInteger('export_pdf')->default(1);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
