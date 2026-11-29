<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aparelhos', function (Blueprint $table) {
            $table->id();
            // Cada aparelho pertence a um cliente (relação 1:N).
            // restrictOnDelete: o banco impede apagar um cliente que ainda tem aparelhos.
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            // Valores usados: celular, tablet, notebook, outro
            $table->string('tipo', 30)->default('celular');
            $table->string('marca', 60);
            $table->string('modelo', 60);
            $table->string('imei_serie', 30)->nullable()->unique();
            $table->string('cor', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aparelhos');
    }
};
