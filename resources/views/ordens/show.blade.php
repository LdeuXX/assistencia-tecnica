@extends('layouts.app')

@section('titulo', 'Ordem #' . $ordem->id)

@section('conteudo')
    @php
        $cor = match ($ordem->status) {
            'aberta' => 'primary',
            'em_andamento' => 'warning',
            'concluida' => 'success',
            'cancelada' => 'secondary',
            default => 'light',
        };
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">
            Ordem de serviço #{{ $ordem->id }}
            <span class="badge text-bg-{{ $cor }}">{{ $ordem->status_texto }}</span>
        </h1>
        <div>
            <a href="{{ route('ordens.edit', $ordem) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('ordens.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Cliente</div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $ordem->cliente->nome }}</div>
                    <div>CPF: {{ $ordem->cliente->cpf }}</div>
                    <div>Telefone: {{ $ordem->cliente->telefone ?: '—' }}</div>
                    <div>E-mail: {{ $ordem->cliente->email ?: '—' }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Aparelho</div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $ordem->aparelho->marca }} {{ $ordem->aparelho->modelo }}</div>
                    <div>Tipo: {{ \App\Models\Aparelho::TIPOS[$ordem->aparelho->tipo] ?? $ordem->aparelho->tipo }}</div>
                    <div>Cor: {{ $ordem->aparelho->cor ?: '—' }}</div>
                    <div>IMEI / série: {{ $ordem->aparelho->imei_serie ?: '—' }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header">Atendimento</div>
                <div class="card-body">
                    <div>Técnico: <span class="fw-semibold">{{ $ordem->tecnico->nome }}</span></div>
                    <div>Entrada: {{ $ordem->data_entrada->format('d/m/Y') }}</div>
                    <div>Conclusão: {{ $ordem->data_conclusao?->format('d/m/Y') ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header">Defeito relatado / observações</div>
        <div class="card-body">{!! nl2br(e($ordem->observacoes ?: 'Nenhuma observação.')) !!}</div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">Serviços</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Serviço</th>
                        <th class="text-end">Qtd.</th>
                        <th class="text-end">Preço unitário</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- $servico->pivot traz os dados da tabela itens_ordem_servico --}}
                    @forelse ($ordem->servicos as $servico)
                        <tr>
                            <td>{{ $servico->nome }}</td>
                            <td class="text-end">{{ $servico->pivot->quantidade }}</td>
                            <td class="text-end">R$ {{ number_format($servico->pivot->preco_unitario, 2, ',', '.') }}</td>
                            <td class="text-end">R$ {{ number_format($servico->pivot->quantidade * $servico->pivot->preco_unitario, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Nenhum serviço nesta ordem.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="3" class="text-end">Valor total</th>
                        <th class="text-end">R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
