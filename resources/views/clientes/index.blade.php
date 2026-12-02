@extends('layouts.app')

@section('titulo', 'Clientes')

@section('conteudo')
    <x-ui.cabecalho titulo="Clientes" :total="$clientes->total()" singular="cliente" plural="clientes"
                    :busca="$busca" rota-novo="clientes.create" rotulo-novo="Novo cliente" />

    {{-- Busca por nome ou CPF (GET /clientes?busca=...) --}}
    <x-ui.busca :acao="route('clientes.index')" :valor="$busca" placeholder="Buscar por nome ou CPF" />

    <div class="card">
        @if ($clientes->isEmpty())
            <x-ui.vazio item="cliente" :busca="$busca" rota-novo="clientes.create" rotulo-novo="Cadastrar o primeiro cliente" />
        @else
            {{-- table-stack: no celular cada linha vira um cartão (o rótulo vem do data-label) --}}
            <div class="table-responsive">
                <table class="table table-hover table-stack align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>E-mail</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clientes as $cliente)
                            <tr>
                                <td class="bn-cell-main">{{ $cliente->nome }}</td>
                                <td data-label="CPF">{{ $cliente->cpf }}</td>
                                <td data-label="Telefone">{{ $cliente->telefone }}</td>
                                <td data-label="E-mail">{{ $cliente->email ?: '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar {{ $cliente->nome }}">Editar</a>
                                    <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" class="d-inline"
                                          onsubmit="return confirm('Excluir este cliente?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" aria-label="Excluir {{ $cliente->nome }}">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">
        {{ $clientes->links('pagination::bootstrap-5') }}
    </div>
@endsection
