@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1 class="h3 mb-4">Sistema de Assistência Técnica</h1>

    <div class="row g-3">
        @foreach ($totais as $rotulo => $total)
            <div class="col-6 col-md-4 col-lg">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <div class="display-6">{{ $total }}</div>
                        <div class="text-muted">{{ $rotulo }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
