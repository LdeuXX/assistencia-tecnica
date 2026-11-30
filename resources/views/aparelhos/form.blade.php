@extends('layouts.app')

{{-- Esta mesma view serve para cadastrar e editar. $aparelho->exists diz qual dos dois é. --}}
@section('titulo', $aparelho->exists ? 'Editar aparelho' : 'Novo aparelho')

@section('conteudo')
    <h1 class="h3 mb-3">{{ $aparelho->exists ? 'Editar aparelho' : 'Novo aparelho' }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST"
                  action="{{ $aparelho->exists ? route('aparelhos.update', $aparelho) : route('aparelhos.store') }}">
                @csrf
                @if ($aparelho->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="cliente_id" class="form-label">Cliente *</label>
                        <select id="cliente_id" name="cliente_id"
                                class="form-select @error('cliente_id') is-invalid @enderror">
                            <option value="">Selecione...</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    @selected(old('cliente_id', $aparelho->cliente_id) == $cliente->id)>
                                    {{ $cliente->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tipo" class="form-label">Tipo *</label>
                        <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                            @foreach ($tipos as $chave => $rotulo)
                                <option value="{{ $chave }}"
                                    @selected(old('tipo', $aparelho->tipo ?? 'celular') == $chave)>
                                    {{ $rotulo }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="marca" class="form-label">Marca *</label>
                        <input type="text" id="marca" name="marca"
                               value="{{ old('marca', $aparelho->marca) }}"
                               class="form-control @error('marca') is-invalid @enderror">
                        @error('marca') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="modelo" class="form-label">Modelo *</label>
                        <input type="text" id="modelo" name="modelo"
                               value="{{ old('modelo', $aparelho->modelo) }}"
                               class="form-control @error('modelo') is-invalid @enderror">
                        @error('modelo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="imei_serie" class="form-label">IMEI / Número de série</label>
                        <input type="text" id="imei_serie" name="imei_serie"
                               value="{{ old('imei_serie', $aparelho->imei_serie) }}"
                               class="form-control @error('imei_serie') is-invalid @enderror">
                        @error('imei_serie') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="cor" class="form-label">Cor</label>
                        <input type="text" id="cor" name="cor"
                               value="{{ old('cor', $aparelho->cor) }}"
                               class="form-control @error('cor') is-invalid @enderror">
                        @error('cor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="{{ route('aparelhos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
