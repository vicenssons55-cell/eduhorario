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
        Schema::create('lotes_modificacion', function (Blueprint $table) {
    $table->id();
    $table->string('descripcion')->nullable();
    $table->enum('tipo', ['horario', 'festivo', 'examenes', 'otro'])->default('otro');
    $table->boolean('revertida')->default(false);
    $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lote_modificacions');
    }
};
