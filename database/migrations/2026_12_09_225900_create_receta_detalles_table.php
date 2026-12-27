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
        // Medicamentos de cada receta (una receta puede tener varios)
        Schema::create('receta_detalles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_receta')->unsigned();
            $table->foreign('id_receta')->references('id')->on('recetas')->onDelete('cascade');
            $table->integer('id_medicamento')->unsigned();
            $table->foreign('id_medicamento')->references('id')->on('medicamentos');
            $table->integer('cantidad')->default(1);
            $table->string('dosis', 100)->comment('Ej. 1 tableta cada 8 horas');
            $table->string('periodo', 100)->comment('Ej. 5 días');
            $table->decimal('precio', 10, 2)->default(0)->comment('Precio unitario al momento de la receta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receta_detalles');
    }
};
