<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use Illuminate\Http\Request;

/**
 * TODO (Vinícius): Ordens de Serviço, a funcionalidade principal (3+ tabelas relacionadas).
 *
 * Os Models e as migrations já estão prontos, com todos os relacionamentos:
 *  - OrdemServico belongsTo Cliente, Aparelho, Tecnico
 *  - OrdemServico belongsToMany Servico (pivô itens_ordem_servico, com quantidade e preco_unitario)
 *  - $ordem->valor_total e $ordem->status_texto já existem como atributos calculados
 *
 * O que fazer:
 *  - index: lista com with(['cliente', 'aparelho', 'tecnico']), valor total e status
 *  - create/edit: formulário com selects de cliente, aparelho (do cliente escolhido) e técnico,
 *    status (OrdemServico::STATUS), data_entrada, data_conclusao, observacoes (defeito relatado)
 *    e uma lista de itens (serviço + quantidade). Pode ser com JavaScript para adicionar linhas.
 *  - store: validar (inclusive o array de itens), criar a OS e gravar os itens com
 *      $ordem->servicos()->attach($servicoId, ['quantidade' => $q, 'preco_unitario' => $servico->preco]);
 *    Use DB::transaction() para gravar a OS e os itens juntos.
 *  - update: atualizar a OS e refazer os itens (detach e attach, ou sync)
 *  - show: detalhes da OS com os itens e o valor total
 *  - destroy: excluir a OS (os itens somem junto, por causa do cascadeOnDelete na migration)
 *  - Confira se o aparelho escolhido pertence ao cliente escolhido.
 *  - Crie as views em resources/views/ordens/ (index, form, show)
 *  - Depois, descomente a linha de ordens em routes/web.php
 */
class OrdemServicoController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $ordens = OrdemServico::query()
            ->with(['cliente', 'aparelho', 'tecnico', 'servicos'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('ordens.index', compact('ordens', 'status'));
    }

    public function create() { abort(501); }

    public function store(Request $request) { abort(501); }

    public function show($id) { abort(501); }

    public function edit($id) { abort(501); }

    public function update(Request $request, $id) { abort(501); }

    public function destroy($id) { abort(501); }
}
