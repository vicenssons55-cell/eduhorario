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
        Schema::create('franjas_horarias', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tramo_id')->constrained('tramos_horarios')->restrictOnDelete();
    $table->foreignId('asignatura_id')->constrained('asignaturas')->restrictOnDelete();
    $table->foreignId('teacher_id')->constrained('users')->restrictOnDelete();
    $table->foreignId('aula_id')->constrained('aulas')->restrictOnDelete();
    $table->tinyInteger('dia_semana');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('franja_horarias');
    }
};
