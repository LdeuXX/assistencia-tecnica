@extends('layouts.app')

@section('titulo', $tecnico->exists ? 'Editar técnico' : 'Novo técnico')

@section('conteudo')
    <div class="bn-head">
        <div>
            <h1>{{ $tecnico->exists ? 'Editar técnico' : 'Novo técnico' }}</h1>
            <p>Quem executa os consertos e recebe as ordens de serviço.</p>
        </div>
    </div>

    <div class="card bn-form">
        <div class="card-body">
            <form method="POST"
                  action="{{ $tecnico->exists ? route('tecnicos.update', $tecnico) : route('tecnicos.store') }}">
                @csrf
                @if ($tecnico->exists)
                    @method('PUT')
                @endif

                <fieldset class="bn-group">
                    <h2>Dados do técnico</h2>
                    <div class="row g-3">
                        <x-ui.campo nome="nome" rotulo="Nome" :valor="$tecnico->nome" obrigatorio />
                        <x-ui.campo nome="telefone" rotulo="Telefone" tipo="tel" :valor="$tecnico->telefone" coluna="col-md-6" />
                        <x-ui.campo nome="especialidade" rotulo="Especialidade" :valor="$tecnico->especialidade" coluna="col-md-6" placeholder="Ex.: Telas e baterias" />
                    </div>
                </fieldset>

                <div class="bn-actions">
                    <button class="btn btn-primary">{{ $tecnico->exists ? 'Salvar alterações' : 'Cadastrar técnico' }}</button>
                    <a href="{{ route('tecnicos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
