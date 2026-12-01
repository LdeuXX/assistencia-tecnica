@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    @php
        // Classe do chip e rótulos por status. Só a apresentação fica aqui; os dados vêm da rota.
        $chip = ['aberta' => 'aberta', 'em_andamento' => 'andamento', 'concluida' => 'concluida', 'cancelada' => 'cancelada'];
        $legenda = [
            'aberta' => ['aberta', 'abertas'],
            'em_andamento' => ['em andamento', 'em andamento'],
            'concluida' => ['concluída', 'concluídas'],
            'cancelada' => ['cancelada', 'canceladas'],
        ];
        $etapas = ['aberta' => 0, 'em_andamento' => 1, 'concluida' => 2];
        $dinheiro = fn ($valor) => 'R$ ' . number_format($valor, 2, ',', '.');
    @endphp

    <section class="bn-stage hero" aria-labelledby="titulo-home">
        <div>
            <h1 id="titulo-home">Cada aparelho, do balcão à entrega.</h1>
            <p class="hero__lead">Cadastre o aparelho, abra a ordem de serviço e acompanhe o conserto até o cliente retirar.</p>
            <div class="hero__actions">
                <a class="btn btn-primary" href="{{ route('ordens.create') }}">Nova ordem</a>
                <a class="btn btn-outline-secondary" href="{{ route('ordens.index') }}">Ver ordens</a>
            </div>
        </div>

        @if ($ultima)
            @php
                $etapa = $etapas[$ultima->status] ?? null; // cancelada: nenhuma etapa acesa
                $imei = $ultima->aparelho->imei_serie;
                // IMEI (só dígitos) é mostrado em grupos de 4; número de série fica como foi digitado.
                $imeiTexto = $imei && ctype_digit($imei) ? trim(chunk_split($imei, 4, ' ')) : $imei;
                $itens = $ultima->servicos->take(3);
                $restantes = $ultima->servicos->count() - $itens->count();
            @endphp
            <a class="ticket ticket--link" href="{{ route('ordens.show', $ultima) }}" aria-label="Abrir a ordem de serviço {{ $ultima->id }}">
                <div class="ticket__top">
                    <div class="ticket__meta">
                        <span class="mono">OS #{{ $ultima->id }}</span>
                        <span>{{ $ultima->data_entrada->format('d/m/Y') }}</span>
                    </div>
                    <h2 class="ticket__device">{{ $ultima->aparelho->modelo }}</h2>
                    <p class="ticket__who">
                        {{ $ultima->cliente->nome }}@if ($imei) · <span class="mono">{{ $imeiTexto }}</span>@endif
                    </p>

                    @if ($ultima->status === 'cancelada')
                        <p class="ticket__who mt-3"><span class="chip chip--cancelada">Cancelada</span></p>
                    @else
                        <ol class="steps" aria-label="Andamento: {{ $ultima->status_texto }}">
                            @foreach (['Aberta', 'Em andamento', 'Concluída'] as $i => $nome)
                                <li @class(['is-done' => $i < $etapa, 'is-now' => $i === $etapa]) style="--n:{{ $i }}"><i></i>{{ $nome }}</li>
                            @endforeach
                        </ol>
                    @endif
                </div>
                <div class="ticket__bottom">
                    <ul class="ticket__lines">
                        @foreach ($itens as $servico)
                            <li>
                                <span>{{ $servico->nome }}@if ($servico->pivot->quantidade > 1) <span class="mono">×{{ $servico->pivot->quantidade }}</span>@endif</span>
                                <span class="mono tnum">{{ $dinheiro($servico->pivot->quantidade * $servico->pivot->preco_unitario) }}</span>
                            </li>
                        @endforeach
                        @if ($restantes > 0)
                            <li><span>e mais {{ $restantes }} {{ $restantes === 1 ? 'serviço' : 'serviços' }}</span></li>
                        @endif
                    </ul>
                    <div class="ticket__total"><span>Total</span><strong>{{ $dinheiro($ultima->valor_total) }}</strong></div>
                    <p class="ticket__tech">Técnico: {{ $ultima->tecnico->nome }}</p>
                </div>
            </a>
        @else
            <div class="panel hero__empty">
                <div class="bn-empty">
                    <strong>Nenhuma ordem ainda</strong>
                    A primeira ordem de serviço aparece aqui, como etiqueta.
                </div>
            </div>
        @endif
    </section>

    <section class="bento" aria-label="Resumo">

        <div class="tile tile--wide">
            <span class="tile__label">Ordens de serviço</span>
            <span class="tile__n">{{ $totalOrdens }}</span>
            @if ($totalOrdens > 0)
                @php
                    $texto = collect($legenda)->filter(fn ($l, $s) => ($porStatus[$s] ?? 0) > 0)
                        ->map(fn ($l, $s) => $porStatus[$s] . ' ' . $l[$porStatus[$s] === 1 ? 0 : 1])->implode(', ');
                @endphp
                <div class="dist" role="img" aria-label="{{ $texto }}">
                    @foreach ($legenda as $status => $l)
                        @if (($porStatus[$status] ?? 0) > 0)
                            <span style="flex:{{ $porStatus[$status] }};--led:var(--bn-{{ $chip[$status] }})"></span>
                        @endif
                    @endforeach
                </div>
                <ul class="dist-legend">
                    @foreach ($legenda as $status => $l)
                        @if (($porStatus[$status] ?? 0) > 0)
                            <li style="--led:var(--bn-{{ $chip[$status] }})">{{ $porStatus[$status] }} {{ $l[$porStatus[$status] === 1 ? 0 : 1] }}</li>
                        @endif
                    @endforeach
                </ul>
            @endif
        </div>

        @foreach ([
            ['clientes', 'Clientes', 'Novo cliente', ''],
            ['aparelhos', 'Aparelhos', 'Novo aparelho', ''],
        ] as [$rota, $rotulo, $novo, $extra])
            <div class="tile tile--link">
                <a class="tile__label stretched-link" href="{{ route($rota . '.index') }}">{{ $rotulo }}</a>
                <span class="tile__n">{{ $totais[$rota] }}</span>
                <div class="tile__foot">
                    <span>Ver todos</span>
                    <a class="tile__add" href="{{ route($rota . '.create') }}" aria-label="{{ $novo }}"><svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></a>
                </div>
            </div>
        @endforeach

        <section class="panel" aria-labelledby="ultimas">
            <div class="panel__head">
                <h2 id="ultimas">Últimas ordens</h2>
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('ordens.index') }}">Ver todas</a>
            </div>
            @if ($ultimas->isEmpty())
                <div class="bn-empty">
                    <strong>Sem ordens por aqui</strong>
                    <a href="{{ route('ordens.create') }}">Abra a primeira ordem de serviço</a>
                </div>
            @else
                <ul class="rows">
                    @foreach ($ultimas as $ordem)
                        <li>
                            <span class="mono">#{{ $ordem->id }}</span>
                            <span>
                                <a class="bn-cell-main stretched-link" href="{{ route('ordens.show', $ordem) }}">{{ $ordem->aparelho->modelo }}</a><br>
                                <span class="bn-cell-sub">{{ $ordem->cliente->nome }}</span>
                            </span>
                            <span class="chip chip--{{ $chip[$ordem->status] }}">{{ $ordem->status_texto }}</span>
                            <span class="tnum">{{ $dinheiro($ordem->valor_total) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        @foreach ([
            ['servicos', 'Serviços', 'Novo serviço'],
            ['tecnicos', 'Técnicos', 'Novo técnico'],
        ] as [$rota, $rotulo, $novo])
            <div class="tile tile--side tile--link">
                <a class="tile__label stretched-link" href="{{ route($rota . '.index') }}">{{ $rotulo }}</a>
                <span class="tile__n">{{ $totais[$rota] }}</span>
                <div class="tile__foot">
                    <span>Ver todos</span>
                    <a class="tile__add" href="{{ route($rota . '.create') }}" aria-label="{{ $novo }}"><svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></a>
                </div>
            </div>
        @endforeach

    </section>
@endsection
