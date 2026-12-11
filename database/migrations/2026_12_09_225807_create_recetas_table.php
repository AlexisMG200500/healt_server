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
        Schema::create('recetas', function (Blueprint $table) {
            $table->increments('id');
            $table->datetime('fecha');
            
            $table->integer('id_paciente')->unsigned();
            $table->foreign('id_paciente')->references('id')->on('pacientes');
            
            $table->integer('id_medico')->unsigned();
            $table->foreign('id_medico')->references('id')->on('medicos');

            $table->string('tipo_medicamento',50);
            $table->string('medicamento',100);
            $table->string('informacion',50);
            $table->string('dosis',100);
            $table->string('periodo',100);
            $table->string('observacion',255);
            $table->string('preciocon',255);
            $table->string('costoadicional',30);
            $table->string('preciomed',30);
            $table->string('totalpagar',30);


            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recetas');
    }
};
