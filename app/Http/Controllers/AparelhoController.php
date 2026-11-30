<?php

namespace App\Http\Controllers;

use App\Models\Aparelho;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AparelhoController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        // with('cliente') carrega os clientes de uma vez só
        // (evita uma consulta extra por linha da tabela).
        $aparelhos = Aparelho::with('cliente')
            ->when($busca, function ($query) use ($busca) {
                // O where com função agrupa os "or" entre parênteses.
                $query->where(function ($q) use ($busca) {
                    $q->where('marca', 'like', "%{$busca}%")
                      ->orWhere('modelo', 'like', "%{$busca}%")
                      ->orWhere('imei_serie', 'like', "%{$busca}%")
                      ->orWhereHas('cliente', function ($c) use ($busca) {
                          $c->where('nome', 'like', "%{$busca}%");
                      });
                });
            })
            ->orderBy('marca')
            ->orderBy('modelo')
            ->paginate(10)
            ->withQueryString();

        return view('aparelhos.index', compact('aparelhos', 'busca'));
    }

    public function create()
    {
        return view('aparelhos.form', $this->dadosDoFormulario(new Aparelho()));
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());

        Aparelho::create($dados);

        return redirect()->route('aparelhos.index')
            ->with('sucesso', 'Aparelho cadastrado com sucesso!');
    }

    public function edit(Aparelho $aparelho)
    {
        return view('aparelhos.form', $this->dadosDoFormulario($aparelho));
    }

    public function update(Request $request, Aparelho $aparelho)
    {
        $dados = $request->validate($this->regras($aparelho->id));

        $aparelho->update($dados);

        return redirect()->route('aparelhos.index')
            ->with('sucesso', 'Aparelho atualizado com sucesso!');
    }

    public function destroy(Aparelho $aparelho)
    {
        // Bloqueia a exclusão se o aparelho já tem ordens de serviço.
        if ($aparelho->ordensServico()->exists()) {
            return redirect()->route('aparelhos.index')
                ->with('erro', 'Não é possível excluir: o aparelho possui ordens de serviço.');
        }

        $aparelho->delete();

        return redirect()->route('aparelhos.index')
            ->with('sucesso', 'Aparelho excluído com sucesso!');
    }

    // Dados que o formulário precisa: o aparelho, os clientes e os tipos.
    private function dadosDoFormulario(Aparelho $aparelho): array
    {
        return [
            'aparelho' => $aparelho,
            'clientes' => Cliente::orderBy('nome')->get(),
            'tipos' => Aparelho::TIPOS,
        ];
    }

    // Ao editar, o IMEI do próprio aparelho é ignorado no "unique",
    // senão daria conflito dele consigo mesmo.
    private function regras(?int $id = null): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'tipo' => ['required', Rule::in(array_keys(Aparelho::TIPOS))],
            'marca' => ['required', 'string', 'max:60'],
            'modelo' => ['required', 'string', 'max:60'],
            'imei_serie' => ['nullable', 'string', 'max:30', Rule::unique('aparelhos', 'imei_serie')->ignore($id)],
            'cor' => ['nullable', 'string', 'max:30'],
        ];
    }
}