<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tecnico extends Model
{
    protected $table = 'tecnicos';

    protected $fillable = ['nome', 'telefone', 'especialidade'];

    // Um técnico é responsável por várias ordens de serviço.
    public function ordensServico(): HasMany
    {
        return $this->hasMany(OrdemServico::class);
    }
}
