<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * TODO (Inacio): CRUD de Serviços. Use o ClienteController como modelo.
 *
 * Campos: nome (obrigatório), descricao (opcional), preco (obrigatório, numérico, min:0).
 * Dicas:
 *  - Na lista, formate o preço: number_format($servico->preco, 2, ',', '.')
 *  - Ao excluir, bloqueie se $servico->ordensServico()->exists()
 *  - Crie as views em resources/views/servicos/ (index.blade.php e form.blade.php)
 *  - Depois, descomente a linha de servicos em routes/web.php
 */
class ServicoController extends Controller
{
    public function index(Request $request) { abort(501, 'Serviços ainda não implementado.'); }

    public function create() { abort(501); }

    public function store(Request $request) { abort(501); }

    public function edit($id) { abort(501); }

    public function update(Request $request, $id) { abort(501); }

    public function destroy($id) { abort(501); }
}
