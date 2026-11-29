@extends('layouts.app')

@section('titulo', 'Ordens de Serviço')

@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Ordens de Serviço</h1>
        <a href="{{ route('ordens.create') }}" class="btn btn-primary">Nova ordem</a>
    </div>

    {{-- Filtro por status (GET /ordens?status=aberta) --}}
    <form method="GET" action="{{ route('ordens.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Todos os status</option>
                @foreach (\App\Models\OrdemServico::STATUS as $chave => $texto)
                    <option value="{{ $chave }}" @selected($status === $chave)>{{ $texto }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Filtrar</button>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nº</th>
                        <th>Cliente</th>
                        <th>Aparelho</th>
                        <th>Técnico</th>
                        <th>Entrada</th>
                        <th>Status</th>
                        <th class="text-end">Valor total</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordens as $ordem)
                        <tr>
                            <td>#{{ $ordem->id }}</td>
                            <td>{{ $ordem->cliente->nome }}</td>
                            <td>{{ $ordem->aparelho->marca }} {{ $ordem->aparelho->modelo }}</td>
                            <td>{{ $ordem->tecnico->nome }}</td>
                            <td>{{ $ordem->data_entrada->format('d/m/Y') }}</td>
                            <td>
                                {{-- Mudança de cor dos status --}}
                                @php
                                    $cor = match ($ordem->status) {
                                        'aberta' => 'primary',
                                        'em_andamento' => 'warning',
                                        'concluida' => 'success',
                                        'cancelada' => 'secondary',
                                        default => 'light',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $cor }}">{{ $ordem->status_texto }}</span>
                            </td>
                            <td class="text-end">R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('ordens.show', $ordem) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                <a href="{{ route('ordens.edit', $ordem) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="POST" action="{{ route('ordens.destroy', $ordem) }}" class="d-inline"
                                      onsubmit="return confirm('Excluir esta ordem de serviço?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Nenhuma ordem de serviço encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $ordens->links('pagination::bootstrap-5') }}
    </div>
@endsection
