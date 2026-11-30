<?php

namespace App\Http\Controllers;

use App\Models\Tecnico;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $tecnicos = Tecnico::query()
            ->when($busca, function ($query) use ($busca) {
                $query->where('nome', 'like', "%{$busca}%")
                      ->orWhere('especialidade', 'like', "%{$busca}%");
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('tecnicos.index', compact('tecnicos', 'busca'));
    }

    public function create()
    {
        return view('tecnicos.form', ['tecnico' => new Tecnico()]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());

        Tecnico::create($dados);

        return redirect()->route('tecnicos.index')
            ->with('sucesso', 'Técnico cadastrado com sucesso!');
    }

    public function edit(Tecnico $tecnico)
    {
        return view('tecnicos.form', compact('tecnico'));
    }

    public function update(Request $request, Tecnico $tecnico)
    {
        $dados = $request->validate($this->regras());

        $tecnico->update($dados);

        return redirect()->route('tecnicos.index')
            ->with('sucesso', 'Técnico atualizado com sucesso!');
    }

    public function destroy(Tecnico $tecnico)
    {
        try {
            $tecnico->delete();

            return redirect()->route('tecnicos.index')
                ->with('sucesso', 'Técnico excluído com sucesso!');
        } catch (QueryException $e) {
            return redirect()->route('tecnicos.index')
                ->with('erro', 'Não é possível excluir: o técnico possui ordens de serviço vinculadas.');
        }
    }

    private function regras(): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'especialidade' => ['nullable', 'string', 'max:80'],
        ];
    }
}
