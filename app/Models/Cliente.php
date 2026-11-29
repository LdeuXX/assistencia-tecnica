<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = ['nome', 'cpf', 'telefone', 'email', 'endereco'];

    // Um cliente tem vários aparelhos.
    public function aparelhos(): HasMany
    {
        return $this->hasMany(Aparelho::class);
    }

    // Um cliente tem várias ordens de serviço.
    public function ordensServico(): HasMany
    {
        return $this->hasMany(OrdemServico::class);
    }
}
