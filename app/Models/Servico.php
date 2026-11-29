<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servico extends Model
{
    protected $table = 'servicos';

    protected $fillable = ['nome', 'descricao', 'preco'];

    // Um serviço pode aparecer em várias ordens de serviço (tabela pivô itens_ordem_servico).
    public function ordensServico(): BelongsToMany
    {
        return $this->belongsToMany(
            OrdemServico::class,
            'itens_ordem_servico',
            'servico_id',
            'ordem_servico_id'
        )->withPivot('quantidade', 'preco_unitario')->withTimestamps();
    }
}
