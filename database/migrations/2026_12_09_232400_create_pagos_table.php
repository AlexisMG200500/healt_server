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
        // Pago de una receta, con cupón opcional (fase 8)
        Schema::create('pagos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_receta')->unsigned();
            $table->foreign('id_receta')->references('id')->on('recetas');
            $table->integer('id_cupon')->unsigned()->nullable();
            $table->foreign('id_cupon')->references('id')->on('cupones');
            $table->decimal('monto', 10, 2)->comment('Total de la receta');
            $table->decimal('descuento', 10, 2)->default(0)->comment('Descuento del cupón');
            $table->decimal('total', 10, 2)->comment('monto - descuento');
            $table->string('metodo', 20)->comment('efectivo / tarjeta / transferencia');
            $table->datetime('fecha');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
