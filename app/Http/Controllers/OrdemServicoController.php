<?php

namespace App\Http\Controllers;

use App\Models\Aparelho;
use App\Models\Cliente;
use App\Models\OrdemServico;
use App\Models\Servico;
use App\Models\Tecnico;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * TODO (Vinícius): Ordens de Serviço, a funcionalidade principal (3+ tabelas relacionadas).
 *
 * Os Models e as migrations já estão prontos, com todos os relacionamentos:
 *  - OrdemServico belongsTo Cliente, Aparelho, Tecnico
 *  - OrdemServico belongsToMany Servico (pivô itens_ordem_servico, com quantidade e preco_unitario)
 *  - $ordem->valor_total e $ordem->status_texto já existem como atributos calculados
 *
 * O que fazer:
 *  - index: lista com with(['cliente', 'aparelho', 'tecnico']), valor total e status OK
 *  - create/edit: formulário com selects de cliente, aparelho (do cliente escolhido) e técnico, OK
 *    status (OrdemServico::STATUS), data_entrada, data_conclusao, observacoes (defeito relatado)
 *    e uma lista de itens (serviço + quantidade). Pode ser com JavaScript para adicionar linhas.
 *  - store: validar (inclusive o array de itens), criar a OS e gravar os itens com
 *      $ordem->servicos()->attach($servicoId, ['quantidade' => $q, 'preco_unitario' => $servico->preco]); OK
 *    Use DB::transaction() para gravar a OS e os itens juntos.
 *  - update: atualizar a OS e refazer os itens (detach e attach, ou sync)
 *  - show: detalhes da OS com os itens e o valor total  OK
 *  - destroy: excluir a OS (os itens somem junto, por causa do cascadeOnDelete na migration) OK
 *  - Confira se o aparelho escolhido pertence ao cliente escolhido. OK
 *  - Crie as views em resources/views/ordens/ (index, form, show) OK
 *  - Depois, descomente a linha de ordens em routes/web.php OK
 */
class OrdemServicoController extends Controller
{
    public function index(Request $request){
        $status = $request->input('status');

        $ordens = OrdemServico::query()
            ->with(['cliente', 'aparelho', 'tecnico', 'servicos'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('ordens.index', compact('ordens', 'status'));
    }

    public function create(){
        $ordem = new OrdemServico(['status' => 'aberta', 'data_entrada' => now()]);

        return view('ordens.form', ['ordem' => $ordem] + $this->dadosFormulario());
    }

    public function store(Request $request){
        $dados = $request->validate($this->regras($request), $this->mensagens(), $this->atributos());

        $itens = $this->montarItens($dados['itens']);

        $ordem = DB::transaction(function () use ($dados, $itens) {
            $ordem = OrdemServico::create(Arr::except($dados, 'itens'));
            $ordem->servicos()->attach($itens); // grava na tabela pivô itens_ordem_servico

            return $ordem;
        });

        return redirect()->route('ordens.show', $ordem)
            ->with('sucesso', 'Ordem de serviço criada com sucesso!');
    }

    public function show(OrdemServico $ordem){
        $ordem->load(['cliente', 'aparelho', 'tecnico', 'servicos']);

        return view('ordens.show', compact('ordem'));
    }

    public function edit(OrdemServico $ordem){
        $ordem->load('servicos');

        return view('ordens.form', ['ordem' => $ordem] + $this->dadosFormulario());
    }

    public function update(Request $request, OrdemServico $ordem){
        $dados = $request->validate($this->regras($request), $this->mensagens(), $this->atributos());

        $ordem->load('servicos');
        $itens = $this->montarItens($dados['itens'], $ordem);

        DB::transaction(function () use ($ordem, $dados, $itens) {
            $ordem->update(Arr::except($dados, 'itens'));

            $ordem->servicos()->sync($itens);
        });

        return redirect()->route('ordens.show', $ordem)
            ->with('sucesso', 'Ordem de serviço atualizada com sucesso!');
    }

    public function destroy(OrdemServico $ordem){
        $ordem->delete();

        return redirect()->route('ordens.index')
            ->with('sucesso', 'Ordem de serviço excluída com sucesso!');
    }

    private function dadosFormulario(): array{
        return [
            'clientes' => Cliente::orderBy('nome')->get(),
            'tecnicos' => Tecnico::orderBy('nome')->get(),
            'servicos' => Servico::orderBy('nome')->get(),
            'aparelhos' => Aparelho::orderBy('marca')->orderBy('modelo')->get()
                ->map(fn ($a) => [
                    'id' => $a->id,
                    'cliente_id' => $a->cliente_id,
                    'rotulo' => "{$a->marca} {$a->modelo} (" . (Aparelho::TIPOS[$a->tipo] ?? $a->tipo) . ')',
                ])
                ->values(),
        ];
    }

    private function regras(Request $request): array{
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            
            'aparelho_id' => [
                'required',
                Rule::exists('aparelhos', 'id')->where('cliente_id', $request->input('cliente_id')),
            ],
            'tecnico_id' => ['required', 'exists:tecnicos,id'],
            'status' => ['required', Rule::in(array_keys(OrdemServico::STATUS))],
            'data_entrada' => ['required', 'date'],
            'data_conclusao' => ['nullable', 'date', 'after_or_equal:data_entrada'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
            
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.servico_id' => ['required', 'exists:servicos,id'],
            'itens.*.quantidade' => ['required', 'integer', 'min:1', 'max:999'],
        ];
    }

    private function mensagens(): array{
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'exists' => 'O valor escolhido em :attribute é inválido.',
            'in' => 'O valor escolhido em :attribute é inválido.',
            'date' => 'O campo :attribute deve ser uma data válida.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'aparelho_id.exists' => 'O aparelho escolhido não pertence a este cliente.',
            'data_conclusao.after_or_equal' => 'A data de conclusão não pode ser anterior à data de entrada.',
            'itens.required' => 'Adicione pelo menos um serviço.',
            'itens.min' => 'Adicione pelo menos um serviço.',
            'itens.*.quantidade.min' => 'A quantidade deve ser de pelo menos 1.',
            'itens.*.quantidade.max' => 'A quantidade máxima por serviço é 999.',
            'observacoes.max' => 'As observações podem ter no máximo 2000 caracteres.',
        ];
    }

    private function atributos(): array{
        return [
            'cliente_id' => 'cliente',
            'aparelho_id' => 'aparelho',
            'tecnico_id' => 'técnico',
            'status' => 'status',
            'data_entrada' => 'data de entrada',
            'data_conclusao' => 'data de conclusão',
            'observacoes' => 'observações',
            'itens.*.servico_id' => 'serviço',
            'itens.*.quantidade' => 'quantidade',
        ];
    }

    private function montarItens(array $itens, ?OrdemServico $ordem = null): array{
        $quantidades = [];
        foreach ($itens as $item) {
            $id = (int) $item['servico_id'];
            $quantidades[$id] = ($quantidades[$id] ?? 0) + (int) $item['quantidade'];
        }

        $servicos = Servico::whereIn('id', array_keys($quantidades))->get()->keyBy('id');
        $jaNaOrdem = $ordem ? $ordem->servicos->keyBy('id') : collect();

        $resultado = [];
        foreach ($quantidades as $id => $quantidade) {
            $resultado[$id] = [
                'quantidade' => $quantidade,
                'preco_unitario' => $jaNaOrdem->has($id)
                    ? $jaNaOrdem[$id]->pivot->preco_unitario
                    : $servicos[$id]->preco,
            ];
        }

        return $resultado;
    }
}