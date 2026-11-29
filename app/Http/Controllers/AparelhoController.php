<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * TODO (Cristiano): CRUD de Aparelhos. Use o ClienteController como modelo.
 *
 * Campos: cliente_id (obrigatório, existe em clientes), tipo (obrigatório, um dos
 *         valores de Aparelho::TIPOS), marca e modelo (obrigatórios),
 *         imei_serie (opcional, único), cor (opcional).
 * Dicas:
 *  - No formulário, um <select> com os clientes: Cliente::orderBy('nome')->get()
 *    e outro <select> com os tipos: Aparelho::TIPOS
 *  - Na lista, mostre o nome do cliente: Aparelho::with('cliente') e $aparelho->cliente->nome
 *  - O IMEI pode ficar vazio, então use 'nullable' e Rule::unique(...)->ignore($id) como o CPF do cliente
 *  - Ao excluir, bloqueie se $aparelho->ordensServico()->exists()
 *  - Crie as views em resources/views/aparelhos/ (index.blade.php e form.blade.php)
 *  - Depois, descomente a linha de aparelhos em routes/web.php
 */
class AparelhoController extends Controller
{
    public function index(Request $request) { abort(501, 'Aparelhos ainda não implementado.'); }

    public function create() { abort(501); }

    public function store(Request $request) { abort(501); }

    public function edit($id) { abort(501); }

    public function update(Request $request, $id) { abort(501); }

    public function destroy($id) { abort(501); }
}
