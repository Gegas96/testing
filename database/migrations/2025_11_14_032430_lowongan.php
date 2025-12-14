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
          Schema::create('lowongan', function (Blueprint $table) {
            $table->integer('id')->primary()->autoIncrement();
            $table->integer('dept_id')->foreign('dept_id')->references('id')->on('departemen');
            $table->string('posisi', 225);
            $table->integer('quota');
            $table->string('deskripsi', 225);

            $table->timestamps();
            $table->string('user_create', 225)->nullable();
            $table->string('user_update', 225)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
