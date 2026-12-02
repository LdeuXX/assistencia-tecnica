<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aparelho extends Model
{
    protected $table = 'aparelhos';

    protected $fillable = ['cliente_id', 'tipo', 'marca', 'modelo', 'imei_serie', 'cor'];

    // chave do banco => texto da tela
    public const TIPOS = [
        'celular' => 'Celular',
        'tablet' => 'Tablet',
        'notebook' => 'Notebook',
        'outro' => 'Outro',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function ordensServico(): HasMany
    {
        return $this->hasMany(OrdemServico::class);
    }
}
