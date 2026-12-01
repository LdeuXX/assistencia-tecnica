@extends('layouts.app')

@section('titulo', $servico->exists ? 'Editar serviço' : 'Novo serviço')

@section('conteudo')
    <div class="bn-head">
        <div>
            <h1>{{ $servico->exists ? 'Editar serviço' : 'Novo serviço' }}</h1>
            <p>O que a assistência oferece e quanto cobra por isso.</p>
        </div>
    </div>

    <div class="card bn-form">
        <div class="card-body">
            <form method="POST"
                  action="{{ $servico->exists ? route('servicos.update', $servico) : route('servicos.store') }}">
                @csrf
                @if ($servico->exists)
                    @method('PUT')
                @endif

                <fieldset class="bn-group">
                    <h2>Dados do serviço</h2>
                    <div class="row g-3">
                        <x-ui.campo nome="nome" rotulo="Nome" :valor="$servico->nome" obrigatorio coluna="col-md-8" />
                        <x-ui.campo nome="preco" rotulo="Preço (R$)" tipo="number" :valor="$servico->preco" obrigatorio coluna="col-md-4"
                                    step="0.01" min="0" inputmode="decimal" />
                        <x-ui.campo nome="descricao" rotulo="Descrição" tipo="textarea" :valor="$servico->descricao"
                                    ajuda="Aparece sob o nome do serviço na lista." />
                    </div>
                </fieldset>

                <div class="bn-actions">
                    <button class="btn btn-primary">{{ $servico->exists ? 'Salvar alterações' : 'Cadastrar serviço' }}</button>
                    <a href="{{ route('servicos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
