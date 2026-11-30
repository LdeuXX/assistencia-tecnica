@extends('layouts.app')

@section('titulo', $servico->exists ? 'Editar serviço' : 'Novo serviço')

@section('conteudo')
    <h1 class="h3 mb-3">{{ $servico->exists ? 'Editar serviço' : 'Novo serviço' }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST"
                  action="{{ $servico->exists ? route('servicos.update', $servico) : route('servicos.store') }}">
                @csrf
                @if ($servico->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" id="nome" name="nome"
                               value="{{ old('nome', $servico->nome) }}"
                               class="form-control @error('nome') is-invalid @enderror">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="preco" class="form-label">Preço (R$) *</label>
                        <input type="number" step="0.01" min="0" id="preco" name="preco"
                               value="{{ old('preco', $servico->preco) }}"
                               class="form-control @error('preco') is-invalid @enderror">
                        @error('preco') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea id="descricao" name="descricao" rows="3"
                                  class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $servico->descricao) }}</textarea>
                        @error('descricao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="{{ route('servicos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
