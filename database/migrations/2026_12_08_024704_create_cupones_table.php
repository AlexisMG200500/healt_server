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
        // Cupones de descuento
        Schema::create('cupones', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo', 20)->unique()->comment('Código del cupón (no se repite)');
            $table->decimal('porcentaje', 5, 2)->comment('Porcentaje de descuento');
            $table->string('descripcion')->nullable();
            $table->date('fecha_vencimiento');
            $table->integer('id_usuario')->unsigned()->nullable();
            $table->foreign('id_usuario')->references('id')->on('usuarios');
            $table->boolean('usado')->default(false)->comment('Un cupón solo se usa una vez');
            $table->integer('id_consulta')->unsigned()->nullable();
            $table->foreign('id_consulta')->references('id')->on('consultas');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cupones');
    }
};
