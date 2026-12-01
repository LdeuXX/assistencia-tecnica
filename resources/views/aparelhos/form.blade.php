@extends('layouts.app')

{{-- Esta mesma view serve para cadastrar e editar. $aparelho->exists diz qual dos dois é. --}}
@section('titulo', $aparelho->exists ? 'Editar aparelho' : 'Novo aparelho')

@section('conteudo')
    <div class="bn-head">
        <div>
            <h1>{{ $aparelho->exists ? 'Editar aparelho' : 'Novo aparelho' }}</h1>
            <p>{{ $aparelho->exists ? 'Corrija os dados do aparelho.' : 'Cadastre o aparelho do cliente para poder abrir ordens de serviço.' }}</p>
        </div>
    </div>

    <div class="card bn-form">
        <div class="card-body">
            <form method="POST"
                  action="{{ $aparelho->exists ? route('aparelhos.update', $aparelho) : route('aparelhos.store') }}">
                @csrf
                @if ($aparelho->exists)
                    @method('PUT')
                @endif

                <fieldset class="bn-group">
                    <h2>Dono do aparelho</h2>
                    <label for="cliente_id" class="form-label">Cliente <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></label>
                    <select id="cliente_id" name="cliente_id"
                            class="form-select @error('cliente_id') is-invalid @enderror"
                            @error('cliente_id') aria-describedby="erro-cliente_id" @enderror>
                        <option value="">Selecione o cliente</option>
                        @foreach ($clientes as $cliente)
                            <option value="{{ $cliente->id }}"
                                @selected(old('cliente_id', $aparelho->cliente_id) == $cliente->id)>
                                {{ $cliente->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('cliente_id') <div class="invalid-feedback" id="erro-cliente_id">{{ $message }}</div> @enderror
                    @if (count($clientes) === 0)
                        <div class="form-text">Nenhum cliente cadastrado. <a href="{{ route('clientes.create') }}">Cadastre o cliente primeiro</a>.</div>
                    @endif
                </fieldset>

                <fieldset class="bn-group">
                    <h2>Aparelho</h2>
                    <div class="mb-3">
                        <span class="form-label d-block" id="rotulo-tipo">Tipo <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></span>
                        {{-- Os 4 tipos vêm de Aparelho::TIPOS; cada um é um botão de rádio estilizado como controle segmentado --}}
                        <div class="seg" role="radiogroup" aria-labelledby="rotulo-tipo">
                            @foreach ($tipos as $chave => $rotulo)
                                <input type="radio" name="tipo" id="tipo-{{ $chave }}" value="{{ $chave }}"
                                       @checked(old('tipo', $aparelho->tipo ?? 'celular') == $chave)>
                                <label for="tipo-{{ $chave }}">{{ $rotulo }}</label>
                            @endforeach
                        </div>
                        @error('tipo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-3">
                        <x-ui.campo nome="marca" rotulo="Marca" :valor="$aparelho->marca" obrigatorio coluna="col-md-6" />
                        <x-ui.campo nome="modelo" rotulo="Modelo" :valor="$aparelho->modelo" obrigatorio coluna="col-md-6" />
                    </div>
                </fieldset>

                <fieldset class="bn-group">
                    <h2>Identificação</h2>
                    <p>O IMEI fica em Configurações, Sobre o telefone, ou discando *#06#.</p>
                    <div class="row g-3">
                        <x-ui.campo nome="imei_serie" rotulo="IMEI ou número de série" :valor="$aparelho->imei_serie" mono coluna="col-md-8" />
                        <x-ui.campo nome="cor" rotulo="Cor" :valor="$aparelho->cor" coluna="col-md-4" placeholder="Ex.: Preto" />
                    </div>
                </fieldset>

                <div class="bn-actions">
                    <button class="btn btn-primary">{{ $aparelho->exists ? 'Salvar alterações' : 'Cadastrar aparelho' }}</button>
                    <a href="{{ route('aparelhos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
