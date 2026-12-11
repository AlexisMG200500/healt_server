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
        Schema::create('consultas', function (Blueprint $table) {
            $table->increments('id');

            $table->integer('id_medico')->unsigned();
            $table->foreign('id_medico')->references('id')->on('medicos');
            
            $table->integer('id_especialidad')->unsigned();
            $table->foreign('id_especialidad')->references('id')->on('especialidades');

            $table->datetime('fecha');

            $table->string('peso');
            $table->string('observaciones');

            $table->integer('id_status')->unsigned();
            $table->foreign('id_status')->references('id')->on('status');

             $table->string('paciente', 150)->nullable();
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
        Schema::dropIfExists('consultas');
    }
};
