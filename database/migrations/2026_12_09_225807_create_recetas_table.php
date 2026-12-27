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
        // Recetas: salen de una consulta (el paciente y el médico vienen de la consulta)
        Schema::create('recetas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_consulta')->unsigned();
            $table->foreign('id_consulta')->references('id')->on('consultas');
            $table->date('fecha');
            $table->text('indicaciones')->nullable();
            $table->decimal('costo_consulta', 10, 2)->default(0);
            $table->decimal('costo_adicional', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0)->comment('Consulta + adicional + medicamentos');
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
