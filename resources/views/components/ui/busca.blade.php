{{-- Busca das listas (GET ?busca=...) --}}
@props(['acao', 'valor' => null, 'placeholder' => 'Buscar'])

<form class="bn-toolbar" method="GET" action="{{ $acao }}" role="search">
    <div class="bn-search">
        <svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input type="text" name="busca" value="{{ $valor }}" class="form-control" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}">
    </div>
    <button class="btn btn-outline-secondary">Buscar</button>
    @if ($valor)
        <a href="{{ $acao }}" class="btn btn-outline-secondary">Limpar</a>
    @endif
</form>
