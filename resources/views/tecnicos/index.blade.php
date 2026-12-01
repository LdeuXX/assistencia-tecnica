@extends('layouts.app')

@section('titulo', 'Técnicos')

@section('conteudo')
    <x-ui.cabecalho titulo="Técnicos" :total="$tecnicos->total()" singular="técnico" plural="técnicos"
                    :busca="$busca" rota-novo="tecnicos.create" rotulo-novo="Novo técnico" />

    {{-- Busca por nome ou especialidade (GET /tecnicos?busca=...) --}}
    <x-ui.busca :acao="route('tecnicos.index')" :valor="$busca" placeholder="Buscar por nome ou especialidade" />

    <div class="card">
        @if ($tecnicos->isEmpty())
            <x-ui.vazio item="técnico" :busca="$busca" rota-novo="tecnicos.create" rotulo-novo="Cadastrar o primeiro técnico" />
        @else
            {{-- table-stack: no celular cada linha vira um cartão (o rótulo vem do data-label) --}}
            <div class="table-responsive">
                <table class="table table-hover table-stack align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nome</th>
                            <th>Telefone</th>
                            <th>Especialidade</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tecnicos as $tecnico)
                            <tr>
                                <td class="bn-cell-main">{{ $tecnico->nome }}</td>
                                <td data-label="Telefone">{{ $tecnico->telefone }}</td>
                                <td data-label="Especialidade">{{ $tecnico->especialidade ?: '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar {{ $tecnico->nome }}">Editar</a>
                                    <form method="POST" action="{{ route('tecnicos.destroy', $tecnico) }}" class="d-inline"
                                          onsubmit="return confirm('Excluir este técnico?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" aria-label="Excluir {{ $tecnico->nome }}">Excluir</button>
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
        {{ $tecnicos->links('pagination::bootstrap-5') }}
    </div>
@endsection
