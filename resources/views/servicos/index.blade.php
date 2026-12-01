@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <x-ui.cabecalho titulo="Serviços" :total="$servicos->total()" singular="serviço" plural="serviços"
                    :busca="$busca" rota-novo="servicos.create" rotulo-novo="Novo serviço" />

    {{-- Busca por nome ou descrição (GET /servicos?busca=...) --}}
    <x-ui.busca :acao="route('servicos.index')" :valor="$busca" placeholder="Buscar por nome ou descrição" />

    <div class="card">
        @if ($servicos->isEmpty())
            <x-ui.vazio item="serviço" :busca="$busca" rota-novo="servicos.create" rotulo-novo="Cadastrar o primeiro serviço" />
        @else
            {{-- table-stack: no celular cada linha vira um cartão (o rótulo vem do data-label) --}}
            <div class="table-responsive">
                <table class="table table-hover table-stack align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Serviço</th>
                            <th class="text-end">Preço</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($servicos as $servico)
                            <tr>
                                <td>
                                    <div class="bn-cell-main">{{ $servico->nome }}</div>
                                    @if ($servico->descricao)
                                        <div class="bn-cell-sub">{{ $servico->descricao }}</div>
                                    @endif
                                </td>
                                <td data-label="Preço" class="text-end tnum">R$ {{ number_format($servico->preco, 2, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('servicos.edit', $servico) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar {{ $servico->nome }}">Editar</a>
                                    <form method="POST" action="{{ route('servicos.destroy', $servico) }}" class="d-inline"
                                          onsubmit="return confirm('Excluir este serviço?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" aria-label="Excluir {{ $servico->nome }}">Excluir</button>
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
        {{ $servicos->links('pagination::bootstrap-5') }}
    </div>
@endsection
