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
        // Respuesta de cada pregunta en una encuesta (fase 10)
        Schema::create('respuestas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_encuesta')->unsigned();
            $table->foreign('id_encuesta')->references('id')->on('encuestas_covid')->onDelete('cascade');
            $table->integer('id_pregunta')->unsigned();
            $table->foreign('id_pregunta')->references('id')->on('preguntas');
            $table->boolean('respuesta')->comment('true = sí, false = no');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestas');
    }
};
