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
        // Estudios y archivos de cada consulta (fase 11)
        Schema::create('archivos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_consulta')->unsigned();
            $table->foreign('id_consulta')->references('id')->on('consultas')->onDelete('cascade');
            $table->string('nombre', 150)->comment('Nombre original del archivo');
            $table->string('ruta', 255)->comment('Dónde se guardó (storage/app/public/archivos)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archivos');
    }
};
