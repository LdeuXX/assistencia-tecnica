<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabela intermediária (pivô) entre ordens_servico e servicos (relação N:N).
     * Uma OS pode ter vários serviços, e um serviço pode estar em várias OS.
     * Guardamos o preço no momento da OS, para o histórico não mudar
     * se o preço do serviço for alterado depois.
     */
    public function up(): void
    {
        Schema::create('itens_ordem_servico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ordem_servico_id')->constrained('ordens_servico')->cascadeOnDelete();
            $table->foreignId('servico_id')->constrained('servicos')->restrictOnDelete();
            $table->unsignedInteger('quantidade')->default(1);
            $table->decimal('preco_unitario', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_ordem_servico');
    }
};
