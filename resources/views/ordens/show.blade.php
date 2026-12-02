@extends('layouts.app')

@section('titulo', 'Ordem #' . $ordem->id)

@section('conteudo')
    @php
        // Etapa atual da etiqueta: 0 aberta, 1 em andamento, 2 concluída. Cancelada não acende etapa.
        $etapa = ['aberta' => 0, 'em_andamento' => 1, 'concluida' => 2][$ordem->status] ?? null;
        $dinheiro = fn ($valor) => 'R$ ' . number_format($valor, 2, ',', '.');
        $aparelho = $ordem->aparelho;
    @endphp

    <div class="bn-head">
        <div>
            <h1>Ordem de serviço #{{ $ordem->id }}</h1>
            <p><x-ui.status :status="$ordem->status" :texto="$ordem->status_texto" /></p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ordens.edit', $ordem) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('ordens.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </div>

    <div class="ficha">
        {{-- A etiqueta: o resumo da ordem, do mesmo jeito que aparece na Home --}}
        <article class="ticket" aria-label="Etiqueta da ordem de serviço {{ $ordem->id }}">
            <div class="ticket__top">
                <div class="ticket__meta">
                    <span class="mono">OS #{{ $ordem->id }}</span>
                    <span>{{ $ordem->data_entrada->format('d/m/Y') }}</span>
                </div>
                <h2 class="ticket__device">{{ $aparelho->marca }} {{ $aparelho->modelo }}</h2>
                <p class="ticket__who">{{ $ordem->cliente->nome }}</p>

                @if ($etapa === null)
                    <p class="ticket__who mt-3"><x-ui.status :status="$ordem->status" :texto="$ordem->status_texto" /></p>
                @else
                    <ol class="steps" aria-label="Andamento: {{ $ordem->status_texto }}">
                        @foreach (['Aberta', 'Em andamento', 'Concluída'] as $i => $nome)
                            <li @class(['is-done' => $i < $etapa, 'is-now' => $i === $etapa]) style="--n:{{ $i }}"><i></i>{{ $nome }}</li>
                        @endforeach
                    </ol>
                @endif
            </div>
            <div class="ticket__bottom">
                {{-- $servico->pivot traz os dados da tabela itens_ordem_servico --}}
                @if ($ordem->servicos->isEmpty())
                    <p class="ticket__tech mt-0 mb-3">Nenhum serviço nesta ordem.</p>
                @else
                    <ul class="ticket__lines">
                        @foreach ($ordem->servicos as $servico)
                            <li>
                                <span>
                                    {{ $servico->nome }}
                                    @if ($servico->pivot->quantidade > 1)
                                        <br><span class="mono">{{ $servico->pivot->quantidade }} × {{ $dinheiro($servico->pivot->preco_unitario) }}</span>
                                    @endif
                                </span>
                                <span class="mono tnum">{{ $dinheiro($servico->pivot->quantidade * $servico->pivot->preco_unitario) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <div class="ticket__total"><span>Valor total</span><strong>{{ $dinheiro($ordem->valor_total) }}</strong></div>
                <p class="ticket__tech">Técnico: {{ $ordem->tecnico->nome }}</p>
            </div>
        </article>

        <div class="ficha__side">
            <section class="card">
                <h2 class="card-header">Cliente</h2>
                <div class="card-body">
                    <p class="bn-cell-main mb-2">{{ $ordem->cliente->nome }}</p>
                    <dl class="bn-dl">
                        <dt>CPF</dt><dd>{{ $ordem->cliente->cpf }}</dd>
                        <dt>Telefone</dt><dd>{{ $ordem->cliente->telefone ?: '—' }}</dd>
                        <dt>E-mail</dt><dd>{{ $ordem->cliente->email ?: '—' }}</dd>
                    </dl>
                </div>
            </section>

            <section class="card">
                <h2 class="card-header">Aparelho</h2>
                <div class="card-body">
                    <p class="bn-cell-main mb-2">{{ $aparelho->marca }} {{ $aparelho->modelo }}</p>
                    <dl class="bn-dl">
                        <dt>Tipo</dt><dd>{{ \App\Models\Aparelho::TIPOS[$aparelho->tipo] ?? $aparelho->tipo }}</dd>
                        <dt>Cor</dt><dd>{{ $aparelho->cor ?: '—' }}</dd>
                        <dt>IMEI / série</dt><dd class="mono">{{ $aparelho->imei_serie ?: '—' }}</dd>
                    </dl>
                </div>
            </section>

            <section class="card">
                <h2 class="card-header">Atendimento</h2>
                <div class="card-body">
                    <dl class="bn-dl">
                        <dt>Técnico</dt><dd>{{ $ordem->tecnico->nome }}</dd>
                        <dt>Entrada</dt><dd>{{ $ordem->data_entrada->format('d/m/Y') }}</dd>
                        <dt>Conclusão</dt><dd>{{ $ordem->data_conclusao?->format('d/m/Y') ?? '—' }}</dd>
                    </dl>
                </div>
            </section>

            <section class="card">
                <h2 class="card-header">Defeito relatado / observações</h2>
                <div class="card-body">{!! nl2br(e($ordem->observacoes ?: 'Nenhuma observação.')) !!}</div>
            </section>
        </div>
    </div>
@endsection
