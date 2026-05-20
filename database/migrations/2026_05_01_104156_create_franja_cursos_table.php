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
        Schema::create('franja_curso', function (Blueprint $table) {
    $table->id();
    $table->foreignId('franja_id')->constrained('franjas_horarias')->cascadeOnDelete();
    $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
    $table->unique(['franja_id', 'curso_id']);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('franja_cursos');
    }
};
