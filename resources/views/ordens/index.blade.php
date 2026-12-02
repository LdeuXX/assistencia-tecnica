@extends('layouts.app')

@section('titulo', 'Ordens de Serviço')

@section('conteudo')
    <x-ui.cabecalho titulo="Ordens de Serviço" :total="$ordens->total()" singular="ordem" plural="ordens" feminino
                    rota-novo="ordens.create" rotulo-novo="Nova ordem" />

    {{-- Filtro por status: cada pílula é um link para /ordens?status=... (o controller já entende esse parâmetro) --}}
    @php
        $classes = ['aberta' => 'aberta', 'em_andamento' => 'andamento', 'concluida' => 'concluida', 'cancelada' => 'cancelada'];
    @endphp
    <nav class="bn-filtros" aria-label="Filtrar por status">
        <a href="{{ route('ordens.index') }}" class="bn-filtro" @if (! $status) aria-current="true" @endif>Todas</a>
        @foreach (\App\Models\OrdemServico::STATUS as $chave => $texto)
            <a href="{{ route('ordens.index', ['status' => $chave]) }}" class="bn-filtro bn-filtro--{{ $classes[$chave] }}"
               @if ($status === $chave) aria-current="true" @endif>{{ $texto }}</a>
        @endforeach
    </nav>

    <div class="card">
        @if ($ordens->isEmpty())
            <x-ui.vazio item="ordem de serviço" feminino :busca="$status ? (\App\Models\OrdemServico::STATUS[$status] ?? $status) : null"
                        rota-novo="ordens.create" rotulo-novo="Abrir a primeira ordem" />
        @else
            {{-- table-stack: no celular cada linha vira um cartão (o rótulo vem do data-label) --}}
            <div class="table-responsive">
                <table class="table table-hover table-stack align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Ordem</th>
                            <th>Técnico</th>
                            <th>Entrada</th>
                            <th>Status</th>
                            <th class="text-end">Valor total</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ordens as $ordem)
                            <tr>
                                <td>
                                    <a href="{{ route('ordens.show', $ordem) }}" class="bn-cell-main">{{ $ordem->aparelho->marca }} {{ $ordem->aparelho->modelo }}</a>
                                    <div class="bn-cell-sub"><span class="mono">#{{ $ordem->id }}</span> · {{ $ordem->cliente->nome }}</div>
                                </td>
                                <td data-label="Técnico">{{ $ordem->tecnico->nome }}</td>
                                <td data-label="Entrada">{{ $ordem->data_entrada->format('d/m/Y') }}</td>
                                <td data-label="Status"><x-ui.status :status="$ordem->status" :texto="$ordem->status_texto" /></td>
                                <td data-label="Valor total" class="text-end tnum">R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('ordens.show', $ordem) }}" class="btn btn-sm btn-outline-secondary"
                                       aria-label="Ver ordem {{ $ordem->id }}">Ver</a>
                                    <a href="{{ route('ordens.edit', $ordem) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar ordem {{ $ordem->id }}">Editar</a>
                                    <form method="POST" action="{{ route('ordens.destroy', $ordem) }}" class="d-inline"
                                          onsubmit="return confirm('Excluir esta ordem de serviço?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" aria-label="Excluir ordem {{ $ordem->id }}">Excluir</button>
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
        {{ $ordens->links('pagination::bootstrap-5') }}
    </div>
@endsection
