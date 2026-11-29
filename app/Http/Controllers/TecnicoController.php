<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * TODO (Inacio): CRUD de Técnicos. Use o ClienteController como modelo.
 *
 * Campos: nome (obrigatório), telefone (opcional), especialidade (opcional).
 * Dicas:
 *  - Ao excluir, bloqueie se $tecnico->ordensServico()->exists()
 *  - Crie as views em resources/views/tecnicos/ (index.blade.php e form.blade.php)
 *  - Depois, descomente a linha de tecnicos em routes/web.php
 */
class TecnicoController extends Controller
{
    public function index(Request $request) { abort(501, 'Técnicos ainda não implementado.'); }

    public function create() { abort(501); }

    public function store(Request $request) { abort(501); }

    public function edit($id) { abort(501); }

    public function update(Request $request, $id) { abort(501); }

    public function destroy($id) { abort(501); }
}
