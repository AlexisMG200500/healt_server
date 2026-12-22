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
        Schema::create('medicos_actuales', function (Blueprint $table) {
            $table->increments('id');
          $table->string('nombre',50);
          $table->string('apellido_paterno',50);
          $table->string('apellido_materno',50);
          $table->string('localidad',50);
          $table->string('telefono',10);
          $table->string('sexo',20);

          $table->integer('id_especialidad')->unsigned();
          $table->foreign('id_especialidad')->references('id')->on('especialidades');

          $table->string('cedula',20);
          $table->string('horainicio',30);
          $table->string('horafin',30);
          $table->string('foto',100);
          $table->string('email',50);
          $table->string('password',30);
              $table->string('usuario', 80)->nullable()->comment('fillable del modelo Medicosactual');
            $table->string('contrasena', 255)->nullable()->comment('fillable del modelo Medicosactual');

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
        Schema::dropIfExists('medicos_actuales');
    }
};
