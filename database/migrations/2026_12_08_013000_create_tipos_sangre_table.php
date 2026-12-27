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
        // Catálogo de tipos de sangre
        Schema::create('tipos_sangre', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tipo', 30)->comment('A+, A-, B+, B-, AB+, AB-, O+, O-');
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
