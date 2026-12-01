{{--
    Estado vazio de uma lista: explica o que houve e o que fazer.
    Uso: <x-ui.vazio item="cliente" :busca="$busca" rota-novo="clientes.create" rotulo-novo="Cadastrar o primeiro cliente" />
--}}
@props(['item' => 'item', 'busca' => null, 'rotaNovo' => null, 'rotuloNovo' => 'Cadastrar', 'feminino' => false])

<div class="bn-empty">
    @if ($busca)
        <strong>Nada encontrado</strong>
        {{ $feminino ? 'Nenhuma' : 'Nenhum' }} {{ $item }} combina com “{{ $busca }}”. Tente outro termo ou limpe a busca.
    @else
        <strong>{{ $feminino ? 'Nenhuma' : 'Nenhum' }} {{ $item }} {{ $feminino ? 'cadastrada' : 'cadastrado' }}</strong>
        @if ($rotaNovo)
            <a href="{{ route($rotaNovo) }}">{{ $rotuloNovo }}</a>
        @endif
    @endif
</div>
