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
        // Eventos del calendario (campañas, pláticas...)
        Schema::create('eventos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_medico')->unsigned()->nullable();
            $table->foreign('id_medico')->references('id')->on('medicos');
            $table->string('titulo', 255);
            $table->string('descripcion', 255)->nullable();
            $table->datetime('fecha_inicio');
            $table->datetime('fecha_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
