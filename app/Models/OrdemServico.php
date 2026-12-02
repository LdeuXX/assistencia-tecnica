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

    // chave do banco => texto da tela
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

    // N:N pela pivô itens_ordem_servico (quantidade e preco_unitario em $servico->pivot).
    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(
            Servico::class,
            'itens_ordem_servico',
            'ordem_servico_id',
            'servico_id'
        )->withPivot('quantidade', 'preco_unitario')->withTimestamps();
    }

    // Soma quantidade x preço unitário dos itens.
    public function getValorTotalAttribute(): float
    {
        return (float) $this->servicos->sum(
            fn ($servico) => $servico->pivot->quantidade * $servico->pivot->preco_unitario
        );
    }

    public function getStatusTextoAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }
}
