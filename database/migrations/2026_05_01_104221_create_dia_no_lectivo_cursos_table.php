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
        Schema::create('dia_no_lectivo_curso', function (Blueprint $table) {
    $table->id();
    $table->foreignId('dia_no_lectivo_id')->constrained('dias_no_lectivos')->cascadeOnDelete();
    $table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
    $table->unique(['dia_no_lectivo_id', 'curso_id']);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dia_no_lectivo_cursos');
    }
};
