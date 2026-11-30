@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Serviços</h1>
        <a href="{{ route('servicos.create') }}" class="btn btn-primary">Novo serviço</a>
    </div>

    <form method="GET" action="{{ route('servicos.index') }}" class="row g-2 mb-3">
        <div class="col">
            <input type="text" name="busca" value="{{ $busca }}" class="form-control" placeholder="Buscar por nome ou descrição">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Buscar</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicos as $servico)
                        <tr>
                            <td>{{ $servico->nome }}</td>
                            <td>{{ $servico->descricao }}</td>
                            <td>R$ {{ number_format($servico->preco, 2, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('servicos.edit', $servico) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="POST" action="{{ route('servicos.destroy', $servico) }}" class="d-inline"
                                      onsubmit="return confirm('Excluir este serviço?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Nenhum serviço encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $servicos->links('pagination::bootstrap-5') }}
    </div>
@endsection
