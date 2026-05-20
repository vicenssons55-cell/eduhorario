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
        Schema::create('log_permisos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
    $table->foreignId('permiso_id')->constrained('permisos')->restrictOnDelete();
    $table->enum('accion', ['concedido', 'revocado']);
    $table->foreignId('realizado_por')->nullable()->constrained('users')->nullOnDelete();
    $table->string('contexto_tipo')->nullable();
    $table->unsignedBigInteger('contexto_id')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_permisos');
    }
};
