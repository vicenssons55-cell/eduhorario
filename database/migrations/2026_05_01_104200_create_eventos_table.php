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
        Schema::create('eventos', function (Blueprint $table) {
    $table->id();
    $table->string('titulo');
    $table->text('descripcion')->nullable();
    $table->enum('tipo', ['charla', 'excursion', 'acto', 'otro']);
    $table->date('fecha');
    $table->foreignId('tramo_inicio_id')->constrained('tramos_horarios')->restrictOnDelete();
    $table->foreignId('tramo_fin_id')->constrained('tramos_horarios')->restrictOnDelete();
    $table->foreignId('aula_id')->nullable()->constrained('aulas')->nullOnDelete();
    $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
