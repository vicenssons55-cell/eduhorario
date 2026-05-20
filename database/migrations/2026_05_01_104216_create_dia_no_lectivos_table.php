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
        Schema::create('dias_no_lectivos', function (Blueprint $table) {
    $table->id();
    $table->date('fecha');
    $table->string('descripcion')->nullable();
    $table->boolean('notificar')->default(false);
    $table->enum('scope', ['centro', 'curso'])->default('centro');
    $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dia_no_lectivos');
    }
};
