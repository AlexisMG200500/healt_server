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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id')->primaryKey()->comment('Id del usuario');
            $table->string('nombre')->comment('Nombre del usuario');
            $table->string('apellido_paterno')->comment('Apellidos del usuario');
            $table->string('apellido_materno')->comment('Apellidos del usuario');
            $table->string('sexo')->comment('Apellidos del usuario');
            $table->date('fecha_nacimiento');
            $table->integer('edad');
            $table->string('telefono',10);
            $table->string('tipo_sangre');
            $table->string('email')->comment('Correo electrónico del usuario');
            $table->string('password')->comment('Contraseña del usuario');
            $table->string('tipo_usuario')->default('administrador');

            // ! Llave foránea
            $table->integer('id_municipio')->unsigned();
            $table->foreign('id_municipio')->references('id')->on('municipios');    
            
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
