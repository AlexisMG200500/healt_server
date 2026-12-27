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
        // Catálogo de tipos de sangre (pasado del proyecto viejo: tabla tipo_sangres)
        Schema::create('tipos_sangre', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tipo', 30);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_sangre');
    }
};
