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
        Schema::create('nivel_asignatura', function (Blueprint $table) {
    $table->id();
    $table->foreignId('nivel_id')->constrained('niveles')->cascadeOnDelete();
    $table->foreignId('asignatura_id')->constrained('asignaturas')->restrictOnDelete();
    $table->enum('tipo', ['obligatoria', 'optativa']);
    $table->unsignedTinyInteger('grupo_optativa')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nivel_asignaturas');
    }
};
