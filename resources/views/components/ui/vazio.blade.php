{{-- Estado vazio das listas (sem registros ou busca sem resultado) --}}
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
