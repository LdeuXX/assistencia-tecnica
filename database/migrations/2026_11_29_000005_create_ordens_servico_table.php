<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordens_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('aparelho_id')->constrained('aparelhos')->restrictOnDelete();
            $table->foreignId('tecnico_id')->constrained('tecnicos')->restrictOnDelete();
            // Valores usados: aberta, em_andamento, concluida, cancelada
            $table->string('status', 20)->default('aberta');
            $table->date('data_entrada');
            $table->date('data_conclusao')->nullable();
            // Aqui entra o defeito relatado pelo cliente e observações do técnico.
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordens_servico');
    }
};
