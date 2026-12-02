<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <meta name="theme-color" content="#0B0C10">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    {{-- Marca que o JavaScript está ativo: só então o menu vira hambúrguer no celular (sem JS, os links continuam visíveis) --}}
    <script>document.documentElement.classList.add('js')</script>
    <title>@yield('titulo', 'Início') - Bancada</title>

    {{-- Fontes e Bootstrap ficam em public/ (sem CDN). O ?v= força o navegador a recarregar o CSS quando ele muda. --}}
    <link rel="preload" href="{{ asset('fonts/bricolage-grotesque-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/onest-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bancada.css') }}?v={{ filemtime(public_path('css/bancada.css')) }}" rel="stylesheet">
</head>
<body>

<a class="bn-skip visually-hidden-focusable" href="#conteudo">Ir para o conteúdo</a>

<header class="bn-nav">
    <nav class="bn-nav__bar" aria-label="Principal">
        <a class="bn-brand" href="{{ route('home') }}"><span class="bn-mark" aria-hidden="true"></span>Bancada</a>

        <div class="bn-links" id="bn-links">
            {{-- O link só aparece quando a rota existe, ou seja, depois que o CRUD é ligado em routes/web.php --}}
            @foreach (['clientes' => 'Clientes', 'aparelhos' => 'Aparelhos', 'servicos' => 'Serviços', 'tecnicos' => 'Técnicos', 'ordens' => 'Ordens'] as $rota => $rotulo)
                @if (Route::has($rota . '.index'))
                    <a class="bn-link {{ request()->routeIs($rota . '.*') ? 'active' : '' }}"
                       href="{{ route($rota . '.index') }}"
                       @if (request()->routeIs($rota . '.*')) aria-current="page" @endif>{{ $rotulo }}</a>
                @endif
            @endforeach
        </div>

        @if (Route::has('ordens.create'))
            <a class="btn btn-primary btn-sm" href="{{ route('ordens.create') }}">
                <svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Nova ordem
            </a>
        @endif

        <button type="button" class="bn-burger" id="bn-burger" aria-expanded="false" aria-controls="bn-links" aria-label="Menu">
            <svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><path class="bn-burger__a" d="M4 8h16M4 16h16"/><path class="bn-burger__b" d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </nav>
</header>

<main class="bn-main" id="conteudo">
    @if (session('sucesso'))
        <div class="alert alert-success" role="status">{{ session('sucesso') }}</div>
    @endif
    @if (session('erro'))
        <div class="alert alert-danger" role="alert">{{ session('erro') }}</div>
    @endif

    @yield('conteudo')
</main>

<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script>
    // Menu do celular: o botão abre e fecha a lista de links; Esc também fecha.
    (function () {
        const nav = document.querySelector('.bn-nav');
        const botao = document.getElementById('bn-burger');
        function definir(aberto) {
            nav.classList.toggle('is-open', aberto);
            botao.setAttribute('aria-expanded', String(aberto));
        }
        botao.addEventListener('click', () => definir(!nav.classList.contains('is-open')));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && nav.classList.contains('is-open')) { definir(false); botao.focus(); }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
