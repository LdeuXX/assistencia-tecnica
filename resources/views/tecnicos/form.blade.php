@extends('layouts.app')

@section('titulo', $tecnico->exists ? 'Editar técnico' : 'Novo técnico')

@section('conteudo')
    <h1 class="h3 mb-3">{{ $tecnico->exists ? 'Editar técnico' : 'Novo técnico' }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST"
                  action="{{ $tecnico->exists ? route('tecnicos.update', $tecnico) : route('tecnicos.store') }}">
                @csrf
                @if ($tecnico->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-12">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" id="nome" name="nome"
                               value="{{ old('nome', $tecnico->nome) }}"
                               class="form-control @error('nome') is-invalid @enderror">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" id="telefone" name="telefone"
                               value="{{ old('telefone', $tecnico->telefone) }}"
                               class="form-control @error('telefone') is-invalid @enderror">
                        @error('telefone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="especialidade" class="form-label">Especialidade</label>
                        <input type="text" id="especialidade" name="especialidade"
                               value="{{ old('especialidade', $tecnico->especialidade) }}"
                               class="form-control @error('especialidade') is-invalid @enderror">
                        @error('especialidade') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="{{ route('tecnicos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
