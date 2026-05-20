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
        Schema::create('permiso_usuario', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('permiso_id')->constrained('permisos')->cascadeOnDelete();
    $table->foreignId('concedido_por')->nullable()->constrained('users')->nullOnDelete();
    $table->string('contexto_tipo')->nullable();
    $table->unsignedBigInteger('contexto_id')->nullable();
    $table->unique(['user_id', 'permiso_id', 'contexto_tipo', 'contexto_id']);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permiso_usuarios');
    }
};
