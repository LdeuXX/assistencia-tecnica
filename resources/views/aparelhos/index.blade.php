@extends('layouts.app')

@section('titulo', 'Aparelhos')

@section('conteudo')
    <x-ui.cabecalho titulo="Aparelhos" :total="$aparelhos->total()" singular="aparelho" plural="aparelhos"
                    :busca="$busca" rota-novo="aparelhos.create" rotulo-novo="Novo aparelho" />

    <x-ui.busca :acao="route('aparelhos.index')" :valor="$busca" placeholder="Buscar aparelho, IMEI ou cliente" />

    <div class="card">
        @if ($aparelhos->isEmpty())
            <x-ui.vazio item="aparelho" :busca="$busca" rota-novo="aparelhos.create" rotulo-novo="Cadastrar o primeiro aparelho" />
        @else
            <div class="table-responsive">
                <table class="table table-hover table-stack align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Aparelho</th>
                            <th>Cliente</th>
                            <th>IMEI / série</th>
                            <th>Cor</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aparelhos as $aparelho)
                            <tr>
                                <td>
                                    <div class="bn-cell-main">{{ $aparelho->modelo }}</div>
                                    <div class="bn-cell-sub">{{ $aparelho->marca }} · {{ \App\Models\Aparelho::TIPOS[$aparelho->tipo] ?? $aparelho->tipo }}</div>
                                </td>
                                <td data-label="Cliente">{{ $aparelho->cliente->nome }}</td>
                                <td data-label="IMEI / série" class="mono">{{ $aparelho->imei_serie ?: '—' }}</td>
                                <td data-label="Cor">{{ $aparelho->cor ?: '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('aparelhos.edit', $aparelho) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar {{ $aparelho->modelo }}">Editar</a>
                                    <form method="POST" action="{{ route('aparelhos.destroy', $aparelho) }}" class="d-inline"
                                          onsubmit="return confirm('Excluir este aparelho?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" aria-label="Excluir {{ $aparelho->modelo }}">Excluir</button>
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
        {{ $aparelhos->links('pagination::bootstrap-5') }}
    </div>
@endsection
