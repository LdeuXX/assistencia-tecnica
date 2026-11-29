<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aparelho extends Model
{
    protected $table = 'aparelhos';

    protected $fillable = ['cliente_id', 'tipo', 'marca', 'modelo', 'imei_serie', 'cor'];

    // Tipos possíveis (chave gravada no banco => texto exibido na tela).
    public const TIPOS = [
        'celular' => 'Celular',
        'tablet' => 'Tablet',
        'notebook' => 'Notebook',
        'outro' => 'Outro',
    ];

    // Um aparelho pertence a um cliente.
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Um aparelho pode ter várias ordens de serviço ao longo do tempo.
    public function ordensServico(): HasMany
    {
        return $this->hasMany(OrdemServico::class);
    }
}
