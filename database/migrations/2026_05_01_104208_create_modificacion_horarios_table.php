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
        Schema::create('modificaciones_horario', function (Blueprint $table) {
    $table->id();
    $table->foreignId('franja_id')->nullable()->constrained('franjas_horarias')->cascadeOnDelete();
    $table->foreignId('lote_id')->nullable()->constrained('lotes_modificacion')->nullOnDelete();
    $table->date('fecha');
    $table->enum('estado', ['cancelada', 'evento', 'desplazada', 'sesion_extra']);
    $table->foreignId('teacher_id')->nullable()->constrained('users')->restrictOnDelete();
    $table->foreignId('asignatura_id')->nullable()->constrained('asignaturas')->restrictOnDelete();
    $table->foreignId('curso_id')->nullable()->constrained('cursos')->restrictOnDelete();
    $table->foreignId('aula_id')->nullable()->constrained('aulas')->nullOnDelete();
    $table->foreignId('tramo_id')->nullable()->constrained('tramos_horarios')->restrictOnDelete();
    $table->foreignId('evento_id')->nullable()->constrained('eventos')->nullOnDelete();
    $table->boolean('revertida')->default(false);
    $table->text('notas')->nullable();
    $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modificacion_horarios');
    }
};
