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
        Schema::create('publicities', function (Blueprint $table) {
            $table->bigIncrements('pub_id'); // chave primária
            $table->string('pub_description', 100);
            $table->string('pub_url', 255)->nullable();
            $table->string('pub_video', 255)->nullable();
            $table->integer('pub_departament_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicities');
    }
};
