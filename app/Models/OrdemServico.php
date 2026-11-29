<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OrdemServico extends Model
{
    protected $table = 'ordens_servico';

    protected $fillable = [
        'cliente_id', 'aparelho_id', 'tecnico_id',
        'status', 'data_entrada', 'data_conclusao', 'observacoes',
    ];

    protected $casts = [
        'data_entrada' => 'date',
        'data_conclusao' => 'date',
    ];

    // Status possíveis (chave gravada no banco => texto exibido na tela).
    public const STATUS = [
        'aberta' => 'Aberta',
        'em_andamento' => 'Em andamento',
        'concluida' => 'Concluída',
        'cancelada' => 'Cancelada',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function aparelho(): BelongsTo
    {
        return $this->belongsTo(Aparelho::class);
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class);
    }

    // Serviços da OS, pela tabela pivô itens_ordem_servico (relação N:N).
    // Em cada serviço, o dado extra da pivô fica em $servico->pivot->quantidade
    // e $servico->pivot->preco_unitario.
    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(
            Servico::class,
            'itens_ordem_servico',
            'ordem_servico_id',
            'servico_id'
        )->withPivot('quantidade', 'preco_unitario')->withTimestamps();
    }

    // Uso: $ordem->valor_total (soma quantidade x preço unitário de cada item).
    public function getValorTotalAttribute(): float
    {
        return (float) $this->servicos->sum(
            fn ($servico) => $servico->pivot->quantidade * $servico->pivot->preco_unitario
        );
    }

    // Uso: $ordem->status_texto
    public function getStatusTextoAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }
}
