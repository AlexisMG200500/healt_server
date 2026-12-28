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
        // Cuentas del sistema: pacientes, médicos y administradores (fase 6)
        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id')->comment('Id del usuario (paciente)');
            $table->string('nombre')->comment('Nombre del paciente');
            $table->string('apellido_paterno')->comment('Apellido paterno');
            $table->string('apellido_materno')->comment('Apellido materno');
            $table->string('sexo', 1)->comment('M o F');
            $table->date('fecha_nacimiento')->nullable()->comment('Pacientes y medicos. La edad se calcula con esta fecha');
            $table->string('telefono', 10);
            $table->integer('id_tipo_sangre')->unsigned()->nullable()->comment('Solo pacientes');
            $table->foreign('id_tipo_sangre')->references('id')->on('tipos_sangre');
            $table->string('email')->unique()->comment('Correo electrónico (no se repite)');
            $table->string('password')->comment('Contraseña encriptada');
            $table->string('tipo_usuario')->default('paciente')->comment('paciente / medico / administrador');
            $table->integer('id_municipio')->unsigned()->nullable();
            $table->foreign('id_municipio')->references('id')->on('municipios');
            // Domicilio del paciente: se elige en Google Maps
            $table->string('direccion', 255)->nullable()->comment('Direccion completa que regresa el mapa');
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
