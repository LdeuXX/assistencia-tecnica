<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD COMPLETO DE CLIENTES (Eduardo).
 *
 * Este controller é o MODELO para os outros CRUDs do grupo.
 * Cada método abaixo corresponde a uma rota do Route::resource:
 *
 *   index    GET    /clientes              lista (com busca e paginação)
 *   create   GET    /clientes/create       formulário vazio
 *   store    POST   /clientes              grava um novo cliente
 *   edit     GET    /clientes/{id}/edit    formulário preenchido
 *   update   PUT    /clientes/{id}         atualiza o cliente
 *   destroy  DELETE /clientes/{id}         exclui o cliente
 */
class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $busca = $request->input('busca');

        $clientes = Cliente::query()
            ->when($busca, function ($query) use ($busca) {
                $query->where('nome', 'like', "%{$busca}%")
                      ->orWhere('cpf', 'like', "%{$busca}%");
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'busca'));
    }

    public function create()
    {
        // Passamos um Cliente vazio para a mesma view servir para criar e editar.
        return view('clientes.form', ['cliente' => new Cliente()]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());

        Cliente::create($dados);

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente cadastrado com sucesso!');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.form', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $dados = $request->validate($this->regras($cliente->id));

        $cliente->update($dados);

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        // Não deixa excluir cliente que já tem aparelhos ou ordens de serviço.
        if ($cliente->aparelhos()->exists() || $cliente->ordensServico()->exists()) {
            return redirect()->route('clientes.index')
                ->with('erro', 'Não é possível excluir: o cliente possui aparelhos ou ordens de serviço.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente excluído com sucesso!');
    }

    /**
     * Regras de validação. Ao editar, o CPF do próprio cliente é ignorado
     * na checagem de "único", senão ele daria conflito consigo mesmo.
     */
    private function regras(?int $id = null): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'cpf' => ['required', 'string', 'max:14', Rule::unique('clientes', 'cpf')->ignore($id)],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:120'],
            'endereco' => ['nullable', 'string', 'max:255'],
        ];
    }
}
