{{--
    Cabeçalho de uma página de lista: título, quantidade e botão de criar.
    Uso: <x-ui.cabecalho titulo="Clientes" :total="$clientes->total()" singular="cliente" plural="clientes"
                         :busca="$busca" rota-novo="clientes.create" rotulo-novo="Novo cliente" />
--}}
@props(['titulo', 'total' => null, 'singular' => 'item', 'plural' => 'itens', 'busca' => null, 'rotaNovo' => null, 'rotuloNovo' => 'Novo', 'feminino' => false])

<div class="bn-head">
    <div>
        <h1>{{ $titulo }}</h1>
        @if (! is_null($total))
            <p>
                @if ($busca)
                    {{ $total }} {{ $total === 1 ? 'resultado' : 'resultados' }} para “{{ $busca }}”.
                @else
                    {{ $total }} {{ $total === 1 ? $singular : $plural }} {{ $feminino ? ($total === 1 ? 'cadastrada' : 'cadastradas') : ($total === 1 ? 'cadastrado' : 'cadastrados') }}.
                @endif
            </p>
        @endif
    </div>

    @if ($rotaNovo)
        <a href="{{ route($rotaNovo) }}" class="btn btn-primary">
            <svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            {{ $rotuloNovo }}
        </a>
    @endif
</div>
