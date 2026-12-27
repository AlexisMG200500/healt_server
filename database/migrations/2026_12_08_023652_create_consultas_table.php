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
        // Consultas: un paciente con un médico en una fecha
        Schema::create('consultas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_paciente')->unsigned();
            $table->foreign('id_paciente')->references('id')->on('usuarios');
            $table->integer('id_medico')->unsigned();
            $table->foreign('id_medico')->references('id')->on('medicos');
            $table->integer('id_status')->unsigned();
            $table->foreign('id_status')->references('id')->on('status');
            $table->datetime('fecha')->index()->comment('Fecha y hora de la consulta');
            $table->text('motivo')->nullable()->comment('Síntomas que escribe el paciente');
            // Signos vitales (los llena el médico)
            $table->decimal('peso', 5, 2)->nullable()->comment('kg');
            $table->decimal('talla', 4, 2)->nullable()->comment('metros');
            $table->decimal('temperatura', 4, 1)->nullable()->comment('°C');
            $table->string('presion', 10)->nullable()->comment('Ej. 120/80');
            $table->text('diagnostico')->nullable()->comment('Lo escribe el médico');
            $table->text('observaciones')->nullable();
            // Un médico no puede tener dos consultas a la misma hora (fase 7)
            $table->unique(['id_medico', 'fecha']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};
