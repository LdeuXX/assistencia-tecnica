@extends('layouts.app')

{{-- Esta mesma view serve para cadastrar e editar. $cliente->exists diz qual dos dois é. --}}
@section('titulo', $cliente->exists ? 'Editar cliente' : 'Novo cliente')

@section('conteudo')
    <div class="bn-head">
        <div>
            <h1>{{ $cliente->exists ? 'Editar cliente' : 'Novo cliente' }}</h1>
            <p>{{ $cliente->exists ? 'Atualize os dados de ' . $cliente->nome . '.' : 'Quem deixa o aparelho na bancada.' }}</p>
        </div>
    </div>

    <div class="card bn-form">
        <div class="card-body">
            <form method="POST"
                  action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}">
                @csrf
                @if ($cliente->exists)
                    @method('PUT')
                @endif

                <fieldset class="bn-group">
                    <h2>Identificação</h2>
                    <div class="row g-3">
                        <x-ui.campo nome="nome" rotulo="Nome" :valor="$cliente->nome" obrigatorio coluna="col-md-8" />
                        <x-ui.campo nome="cpf" rotulo="CPF" :valor="$cliente->cpf" obrigatorio coluna="col-md-4" placeholder="000.000.000-00" />
                    </div>
                </fieldset>

                <fieldset class="bn-group">
                    <h2>Contato</h2>
                    <div class="row g-3">
                        <x-ui.campo nome="telefone" rotulo="Telefone" tipo="tel" :valor="$cliente->telefone" coluna="col-md-6" />
                        <x-ui.campo nome="email" rotulo="E-mail" tipo="email" :valor="$cliente->email" coluna="col-md-6" />
                        <x-ui.campo nome="endereco" rotulo="Endereço" :valor="$cliente->endereco" />
                    </div>
                </fieldset>

                <div class="bn-actions">
                    <button class="btn btn-primary">{{ $cliente->exists ? 'Salvar alterações' : 'Cadastrar cliente' }}</button>
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
