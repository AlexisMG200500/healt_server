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
        // Médicos de la clínica
        Schema::create('medicos', function (Blueprint $table) {
            $table->increments('id');
            // Nombre, apellidos, sexo, fecha de nacimiento, telefono y email del medico
            // estan en su cuenta de usuarios (id_usuario): asi no se repiten
            // Direccion del consultorio: se elige en Google Maps (ya no se escribe por partes)
            $table->string('direccion', 255)->nullable()->comment('Direccion completa que regresa el mapa');
            $table->string('numero_interior')->nullable()->comment('Consultorio, piso o local (el mapa no lo sabe)');
            $table->integer('id_municipio')->unsigned()->nullable();
            $table->foreign('id_municipio')->references('id')->on('municipios');
            // Cuenta del médico para iniciar sesión (su contraseña está en usuarios) (fase 6)
            $table->integer('id_usuario')->unsigned()->unique();
            $table->foreign('id_usuario')->references('id')->on('usuarios');
            $table->integer('id_especialidad')->unsigned();
            $table->foreign('id_especialidad')->references('id')->on('especialidades');
            $table->string('cedula', 20)->nullable();
            // Los horarios de atencion estan por dia en la tabla horarios_medico
            $table->decimal('precio_consulta', 10, 2)->default(0)->comment('Costo de la consulta');
            $table->string('foto', 150)->nullable()->default('sinfoto.jpg');
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicos');
    }
};
