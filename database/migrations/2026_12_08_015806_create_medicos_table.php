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
        Schema::create('medicos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno');

            $table->string('localidad', 50)->nullable();

            $table->string('sexo',1);
            $table->integer('edad')->nullable();
            $table->string('telefono',10);
            $table->string('email');
            $table->string('password');
            $table->string('calle')->nullable();
            $table->string('numero_exterior')->nullable();
            $table->string('numero_interior')->nullable();

            $table->integer('id_municipio')->unsigned()->nullable();
            $table->foreign('id_municipio')->references('id')->on('municipios');

            $table->string('colonia')->nullable();

            $table->integer('id_especialidad')->unsigned();
            $table->foreign('id_especialidad')->references('id')->on('especialidades');

            $table->string('cedula', 20)->nullable();
            $table->string('hora_inicio', 30)->nullable();
            $table->string('hora_fin', 30)->nullable();

            $table->time('hora_entrada')->nullable();
            $table->time('hora_salida')->nullable();

            $table->string('img', 150)->nullable()->default('sinfoto.jpg');
            $table->string('tipo', 20)->default('medico')->comment('Se guarda en la sesión sessiontipom');
            $table->string('direccion_clinica', 150)->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->string('foto')->nullable();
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
