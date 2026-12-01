@extends('layouts.app')

@section('titulo', $ordem->exists ? 'Editar ordem #' . $ordem->id : 'Nova ordem de serviço')

@section('conteudo')
    <h1 class="h3 mb-3">{{ $ordem->exists ? 'Editar ordem de serviço #' . $ordem->id : 'Nova ordem de serviço' }}</h1>

    @php
        $itensAtuais = old('itens', $ordem->exists
            ? $ordem->servicos->map(fn ($s) => ['servico_id' => $s->id, 'quantidade' => $s->pivot->quantidade])->values()->all()
            : [['servico_id' => '', 'quantidade' => 1]]);
        $itensAtuais = array_values($itensAtuais);

        $errosItens = collect($errors->get('itens'))
            ->concat(collect($errors->get('itens.*'))->flatten())
            ->unique();
    @endphp

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST"
                  action="{{ $ordem->exists ? route('ordens.update', $ordem) : route('ordens.store') }}">
                @csrf
                @if ($ordem->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="cliente_id" class="form-label">Cliente *</label>
                        <select id="cliente_id" name="cliente_id"
                                class="form-select @error('cliente_id') is-invalid @enderror">
                            <option value="">Selecione o cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}"
                                    @selected((string) old('cliente_id', $ordem->cliente_id) === (string) $cliente->id)>
                                    {{ $cliente->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="aparelho_id" class="form-label">Aparelho *</label>
                        
                        <select id="aparelho_id" name="aparelho_id"
                                class="form-select @error('aparelho_id') is-invalid @enderror"></select>
                        @error('aparelho_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="tecnico_id" class="form-label">Técnico *</label>
                        <select id="tecnico_id" name="tecnico_id"
                                class="form-select @error('tecnico_id') is-invalid @enderror">
                            <option value="">Selecione o técnico</option>
                            @foreach ($tecnicos as $tecnico)
                                <option value="{{ $tecnico->id }}"
                                    @selected((string) old('tecnico_id', $ordem->tecnico_id) === (string) $tecnico->id)>
                                    {{ $tecnico->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('tecnico_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label">Status *</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach (\App\Models\OrdemServico::STATUS as $chave => $texto)
                                <option value="{{ $chave }}" @selected(old('status', $ordem->status) === $chave)>{{ $texto }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="data_entrada" class="form-label">Data de entrada *</label>
                        <input type="date" id="data_entrada" name="data_entrada"
                               value="{{ old('data_entrada', $ordem->data_entrada?->format('Y-m-d')) }}"
                               class="form-control @error('data_entrada') is-invalid @enderror">
                        @error('data_entrada') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="data_conclusao" class="form-label">Data de conclusão</label>
                        <input type="date" id="data_conclusao" name="data_conclusao"
                               value="{{ old('data_conclusao', $ordem->data_conclusao?->format('Y-m-d')) }}"
                               class="form-control @error('data_conclusao') is-invalid @enderror">
                        @error('data_conclusao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="observacoes" class="form-label">Defeito relatado / observações</label>
                        <textarea id="observacoes" name="observacoes" rows="3"
                                  class="form-control @error('observacoes') is-invalid @enderror">{{ old('observacoes', $ordem->observacoes) }}</textarea>
                        @error('observacoes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h5 mb-0">Serviços da ordem *</h2>
                    <button type="button" id="add-item" class="btn btn-sm btn-outline-primary">+ Adicionar serviço</button>
                </div>

                @foreach ($errosItens as $mensagem)
                    <div class="text-danger small mb-2">{{ $mensagem }}</div>
                @endforeach

                <div id="itens">
                    @foreach ($itensAtuais as $i => $item)
                        <div class="row g-2 mb-2 linha-item">
                            <div class="col-md-8">
                                <select name="itens[{{ $i }}][servico_id]"
                                        class="form-select @error("itens.$i.servico_id") is-invalid @enderror">
                                    <option value="">Selecione o serviço</option>
                                    @foreach ($servicos as $servico)
                                        <option value="{{ $servico->id }}" @selected((string) ($item['servico_id'] ?? '') === (string) $servico->id)>
                                            {{ $servico->nome }} - R$ {{ number_format($servico->preco, 2, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-8 col-md-3">
                                <input type="number" min="1" name="itens[{{ $i }}][quantidade]" placeholder="Qtd."
                                       value="{{ $item['quantidade'] ?? 1 }}"
                                       class="form-control @error("itens.$i.quantidade") is-invalid @enderror">
                            </div>
                            <div class="col-4 col-md-1 d-grid">
                                <button type="button" class="btn btn-outline-danger remover-item" title="Remover">&times;</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <template id="modelo-item">
                    <div class="row g-2 mb-2 linha-item">
                        <div class="col-md-8">
                            <select name="itens[__INDEX__][servico_id]"
                                    class="form-select">
                                <option value="">Selecione o serviço</option>
                                @foreach ($servicos as $servico)
                                    <option value="{{ $servico->id }}">
                                        {{ $servico->nome }} - R$ {{ number_format($servico->preco, 2, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-8 col-md-3">
                            <input type="number" min="1" name="itens[__INDEX__][quantidade]" placeholder="Qtd."
                                   value="1"
                                   class="form-control">
                        </div>
                        <div class="col-4 col-md-1 d-grid">
                            <button type="button" class="btn btn-outline-danger remover-item" title="Remover">&times;</button>
                        </div>
                    </div>
                </template>

                <div class="mt-4">
                    <button class="btn btn-primary">Salvar</button>
                    <a href="{{ $ordem->exists ? route('ordens.show', $ordem) : route('ordens.index') }}"
                       class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const aparelhos = @json($aparelhos);
    const selCliente = document.getElementById('cliente_id');
    const selAparelho = document.getElementById('aparelho_id');

    function carregarAparelhos(selecionado) {
        selAparelho.innerHTML = '';

        if (!selCliente.value) {
            selAparelho.add(new Option('Escolha um cliente primeiro', ''));
            return;
        }

        const doCliente = aparelhos.filter(a => String(a.cliente_id) === selCliente.value);

        if (doCliente.length === 0) {
            selAparelho.add(new Option('Este cliente não tem aparelhos cadastrados', ''));
            return;
        }

        selAparelho.add(new Option('Selecione o aparelho', ''));
        doCliente.forEach(a => {
            selAparelho.add(new Option(a.rotulo, a.id, false, String(a.id) === String(selecionado)));
        });
    }

    selCliente.addEventListener('change', () => carregarAparelhos(null));
    
    carregarAparelhos(@json(old('aparelho_id', $ordem->aparelho_id)));

    const lista = document.getElementById('itens');
    const modelo = document.getElementById('modelo-item').innerHTML;

    document.getElementById('add-item').addEventListener('click', () => {
        const proximo = lista.querySelectorAll('.linha-item').length;
        lista.insertAdjacentHTML('beforeend', modelo.replaceAll('__INDEX__', proximo));
    });

    lista.addEventListener('click', (e) => {
        const botao = e.target.closest('.remover-item');
        if (!botao) return;
        botao.closest('.linha-item').remove();
        renumerar();
    });

    function renumerar() {
        lista.querySelectorAll('.linha-item').forEach((linha, i) => {
            linha.querySelectorAll('[name]').forEach(campo => {
                campo.name = campo.name.replace(/itens\[\d+\]/, `itens[${i}]`);
            });
        });
    }
</script>
@endpush
