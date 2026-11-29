<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Início') - Assistência Técnica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">📱 Assistência Técnica</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav">
                {{-- O link só aparece quando a rota existe, ou seja, depois que o CRUD é ligado em routes/web.php --}}
                @foreach (['clientes' => 'Clientes', 'aparelhos' => 'Aparelhos', 'servicos' => 'Serviços', 'tecnicos' => 'Técnicos', 'ordens' => 'Ordens de Serviço'] as $rota => $rotulo)
                    @if (Route::has($rota . '.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($rota . '.*') ? 'active' : '' }}"
                               href="{{ route($rota . '.index') }}">{{ $rotulo }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('sucesso'))
        <div class="alert alert-success">{{ session('sucesso') }}</div>
    @endif
    @if (session('erro'))
        <div class="alert alert-danger">{{ session('erro') }}</div>
    @endif

    @yield('conteudo')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
