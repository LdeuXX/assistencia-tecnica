<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        // Cliente vazio: a mesma view serve para criar e editar.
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
        // Bloqueia a exclusão se houver aparelhos ou ordens vinculados.
        if ($cliente->aparelhos()->exists() || $cliente->ordensServico()->exists()) {
            return redirect()->route('clientes.index')
                ->with('erro', 'Não é possível excluir: o cliente possui aparelhos ou ordens de serviço.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('sucesso', 'Cliente excluído com sucesso!');
    }

    // No update, o próprio CPF é ignorado na regra unique.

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
