<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $servicos = Servico::query()
            ->when($busca, function ($query) use ($busca) {
                $query->where('nome', 'like', "%{$busca}%")
                      ->orWhere('descricao', 'like', "%{$busca}%");
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('servicos.index', compact('servicos', 'busca'));
    }

    public function create()
    {
        return view('servicos.form', ['servico' => new Servico()]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());

        Servico::create($dados);

        return redirect()->route('servicos.index')
            ->with('sucesso', 'Serviço cadastrado com sucesso!');
    }

    public function edit(Servico $servico)
    {
        return view('servicos.form', compact('servico'));
    }

    public function update(Request $request, Servico $servico)
    {
        $dados = $request->validate($this->regras());

        $servico->update($dados);

        return redirect()->route('servicos.index')
            ->with('sucesso', 'Serviço atualizado com sucesso!');
    }

    public function destroy(Servico $servico)
    {
        try {
            $servico->delete();

            return redirect()->route('servicos.index')
                ->with('sucesso', 'Serviço excluído com sucesso!');
        } catch (QueryException $e) {
            return redirect()->route('servicos.index')
                ->with('erro', 'Não é possível excluir: o serviço está vinculado a uma ordem de serviço.');
        }
    }

    private function regras(): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string'],
            'preco' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }
}
