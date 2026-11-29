@extends('layouts.app')

{{-- Esta mesma view serve para cadastrar e editar. $cliente->exists diz qual dos dois é. --}}
@section('titulo', $cliente->exists ? 'Editar cliente' : 'Novo cliente')

@section('conteudo')
    <h1 class="h3 mb-3">{{ $cliente->exists ? 'Editar cliente' : 'Novo cliente' }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST"
                  action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}">
                @csrf
                @if ($cliente->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" id="nome" name="nome"
                               value="{{ old('nome', $cliente->nome) }}"
                               class="form-control @error('nome') is-invalid @enderror">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="cpf" class="form-label">CPF *</label>
                        <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00"
                               value="{{ old('cpf', $cliente->cpf) }}"
                               class="form-control @error('cpf') is-invalid @enderror">
                        @error('cpf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" id="telefone" name="telefone"
                               value="{{ old('telefone', $cliente->telefone) }}"
                               class="form-control @error('telefone') is-invalid @enderror">
                        @error('telefone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $cliente->email) }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="endereco" class="form-label">Endereço</label>
                        <input type="text" id="endereco" name="endereco"
                               value="{{ old('endereco', $cliente->endereco) }}"
                               class="form-control @error('endereco') is-invalid @enderror">
                        @error('endereco') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
