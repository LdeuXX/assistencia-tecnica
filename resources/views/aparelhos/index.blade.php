@extends('layouts.app')

@section('titulo', 'Aparelhos')

@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Aparelhos</h1>
        <a href="{{ route('aparelhos.create') }}" class="btn btn-primary">Novo aparelho</a>
    </div>

    {{-- Busca por marca, modelo, IMEI/série ou nome do cliente (GET /aparelhos?busca=...) --}}
    <form method="GET" action="{{ route('aparelhos.index') }}" class="row g-2 mb-3">
        <div class="col">
            <input type="text" name="busca" value="{{ $busca }}" class="form-control"
                   placeholder="Buscar por marca, modelo, IMEI/série ou cliente">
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
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                        <th>IMEI / Série</th>
                        <th>Cor</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aparelhos as $aparelho)
                        <tr>
                            <td>{{ $aparelho->cliente->nome }}</td>
                            {{-- TIPOS traduz a chave do banco ("celular") para o texto da tela ("Celular") --}}
                            <td>{{ \App\Models\Aparelho::TIPOS[$aparelho->tipo] ?? $aparelho->tipo }}</td>
                            <td>{{ $aparelho->marca }}</td>
                            <td>{{ $aparelho->modelo }}</td>
                            <td>{{ $aparelho->imei_serie }}</td>
                            <td>{{ $aparelho->cor }}</td>
                            <td class="text-end">
                                <a href="{{ route('aparelhos.edit', $aparelho) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="POST" action="{{ route('aparelhos.destroy', $aparelho) }}" class="d-inline"
                                      onsubmit="return confirm('Excluir este aparelho?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Nenhum aparelho encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $aparelhos->links('pagination::bootstrap-5') }}
    </div>
@endsection
