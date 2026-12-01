@extends('layouts.app')

@section('titulo', $ordem->exists ? 'Editar ordem #' . $ordem->id : 'Nova ordem de serviço')

@section('conteudo')
    @php
        $itensAtuais = old('itens', $ordem->exists
            ? $ordem->servicos->map(fn ($s) => ['servico_id' => $s->id, 'quantidade' => $s->pivot->quantidade])->values()->all()
            : [['servico_id' => '', 'quantidade' => 1]]);
        $itensAtuais = array_values($itensAtuais);

        $errosItens = collect($errors->get('itens'))
            ->concat(collect($errors->get('itens.*'))->flatten())
            ->unique();
    @endphp

    <div class="bn-head">
        <div>
            <h1>{{ $ordem->exists ? 'Editar ordem de serviço #' . $ordem->id : 'Nova ordem de serviço' }}</h1>
            <p>{{ $ordem->exists ? 'Atualize o andamento, os serviços e o técnico responsável.' : 'Escolha o cliente e o aparelho, descreva o defeito e liste os serviços.' }}</p>
        </div>
    </div>

    <div class="card bn-form bn-form--wide">
        <div class="card-body">
            <form method="POST"
                  action="{{ $ordem->exists ? route('ordens.update', $ordem) : route('ordens.store') }}">
                @csrf
                @if ($ordem->exists)
                    @method('PUT')
                @endif

                <fieldset class="bn-group">
                    <h2>Cliente e aparelho</h2>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="cliente_id" class="form-label">Cliente <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></label>
                            <select id="cliente_id" name="cliente_id"
                                    class="form-select @error('cliente_id') is-invalid @enderror"
                                    @error('cliente_id') aria-describedby="erro-cliente_id" @enderror>
                                <option value="">Selecione o cliente</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id }}"
                                        @selected((string) old('cliente_id', $ordem->cliente_id) === (string) $cliente->id)>
                                        {{ $cliente->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cliente_id') <div class="invalid-feedback" id="erro-cliente_id">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="aparelho_id" class="form-label">Aparelho <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></label>
                            {{-- As opções são preenchidas pelo JavaScript no fim da página, conforme o cliente escolhido --}}
                            <select id="aparelho_id" name="aparelho_id"
                                    class="form-select @error('aparelho_id') is-invalid @enderror"
                                    @error('aparelho_id') aria-describedby="erro-aparelho_id" @enderror></select>
                            @error('aparelho_id') <div class="invalid-feedback" id="erro-aparelho_id">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="tecnico_id" class="form-label">Técnico <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></label>
                            <select id="tecnico_id" name="tecnico_id"
                                    class="form-select @error('tecnico_id') is-invalid @enderror"
                                    @error('tecnico_id') aria-describedby="erro-tecnico_id" @enderror>
                                <option value="">Selecione o técnico</option>
                                @foreach ($tecnicos as $tecnico)
                                    <option value="{{ $tecnico->id }}"
                                        @selected((string) old('tecnico_id', $ordem->tecnico_id) === (string) $tecnico->id)>
                                        {{ $tecnico->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('tecnico_id') <div class="invalid-feedback" id="erro-tecnico_id">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </fieldset>

                <fieldset class="bn-group">
                    <h2>Andamento</h2>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror"
                                    @error('status') aria-describedby="erro-status" @enderror>
                                @foreach (\App\Models\OrdemServico::STATUS as $chave => $texto)
                                    <option value="{{ $chave }}" @selected(old('status', $ordem->status) === $chave)>{{ $texto }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback" id="erro-status">{{ $message }}</div> @enderror
                        </div>

                        <x-ui.campo nome="data_entrada" rotulo="Data de entrada" tipo="date" obrigatorio coluna="col-md-4"
                                    :valor="$ordem->data_entrada?->format('Y-m-d')" />
                        <x-ui.campo nome="data_conclusao" rotulo="Data de conclusão" tipo="date" coluna="col-md-4"
                                    :valor="$ordem->data_conclusao?->format('Y-m-d')" />
                    </div>
                </fieldset>

                <fieldset class="bn-group">
                    <h2>Defeito relatado</h2>
                    <div class="row g-3">
                        <x-ui.campo nome="observacoes" rotulo="Defeito relatado / observações" tipo="textarea" :valor="$ordem->observacoes"
                                    ajuda="O que o cliente contou e o que você notou ao receber o aparelho." />
                    </div>
                </fieldset>

                <fieldset class="bn-group">
                    <div class="bn-group__head">
                        <h2>Serviços da ordem <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span></h2>
                        <button type="button" id="add-item" class="btn btn-sm btn-outline-primary">
                            <svg class="bn-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                            Adicionar serviço
                        </button>
                    </div>

                    @foreach ($errosItens as $mensagem)
                        <div class="invalid-feedback d-block mb-2">{{ $mensagem }}</div>
                    @endforeach

                    <div id="itens">
                        @foreach ($itensAtuais as $i => $item)
                            <div class="row g-2 mb-2 linha-item">
                                <div class="col-md-8">
                                    <select name="itens[{{ $i }}][servico_id]" aria-label="Serviço"
                                            class="form-select @error("itens.$i.servico_id") is-invalid @enderror">
                                        <option value="">Selecione o serviço</option>
                                        @foreach ($servicos as $servico)
                                            <option value="{{ $servico->id }}" data-preco="{{ $servico->preco }}"
                                                @selected((string) ($item['servico_id'] ?? '') === (string) $servico->id)>
                                                {{ $servico->nome }} - R$ {{ number_format($servico->preco, 2, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-8 col-md-3">
                                    <input type="number" min="1" name="itens[{{ $i }}][quantidade]" placeholder="Qtd." aria-label="Quantidade"
                                           value="{{ $item['quantidade'] ?? 1 }}"
                                           class="form-control @error("itens.$i.quantidade") is-invalid @enderror">
                                </div>
                                <div class="col-4 col-md-1 d-grid">
                                    <button type="button" class="btn btn-outline-danger remover-item" aria-label="Remover serviço" title="Remover">&times;</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <template id="modelo-item">
                        <div class="row g-2 mb-2 linha-item">
                            <div class="col-md-8">
                                <select name="itens[__INDEX__][servico_id]" aria-label="Serviço"
                                        class="form-select">
                                    <option value="">Selecione o serviço</option>
                                    @foreach ($servicos as $servico)
                                        <option value="{{ $servico->id }}" data-preco="{{ $servico->preco }}">
                                            {{ $servico->nome }} - R$ {{ number_format($servico->preco, 2, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-8 col-md-3">
                                <input type="number" min="1" name="itens[__INDEX__][quantidade]" placeholder="Qtd." aria-label="Quantidade"
                                       value="1"
                                       class="form-control">
                            </div>
                            <div class="col-4 col-md-1 d-grid">
                                <button type="button" class="btn btn-outline-danger remover-item" aria-label="Remover serviço" title="Remover">&times;</button>
                            </div>
                        </div>
                    </template>

                    {{-- Total que se atualiza sozinho (só para conferência; o valor gravado é calculado no servidor) --}}
                    <div class="bn-total" aria-live="polite">
                        <span>Total estimado{{ $ordem->exists ? ' (preços atuais do cadastro)' : '' }}</span>
                        <strong id="total-estimado">R$ 0,00</strong>
                    </div>
                </fieldset>

                <div class="bn-actions">
                    <button class="btn btn-primary">{{ $ordem->exists ? 'Salvar alterações' : 'Abrir ordem' }}</button>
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
    const totalEl = document.getElementById('total-estimado');

    // Soma quantidade x preço (data-preco da opção escolhida) de cada linha.
    function atualizarTotal() {
        let total = 0;
        lista.querySelectorAll('.linha-item').forEach(linha => {
            const opcao = linha.querySelector('select').selectedOptions[0];
            const qtd = parseInt(linha.querySelector('input[type=number]').value, 10) || 0;
            if (opcao && opcao.dataset.preco) total += parseFloat(opcao.dataset.preco) * qtd;
        });
        totalEl.textContent = total.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    document.getElementById('add-item').addEventListener('click', () => {
        const proximo = lista.querySelectorAll('.linha-item').length;
        lista.insertAdjacentHTML('beforeend', modelo.replaceAll('__INDEX__', proximo));
        atualizarTotal();
    });

    lista.addEventListener('click', (e) => {
        const botao = e.target.closest('.remover-item');
        if (!botao) return;
        botao.closest('.linha-item').remove();
        renumerar();
        atualizarTotal();
    });

    lista.addEventListener('input', atualizarTotal);
    lista.addEventListener('change', atualizarTotal);

    function renumerar() {
        lista.querySelectorAll('.linha-item').forEach((linha, i) => {
            linha.querySelectorAll('[name]').forEach(campo => {
                campo.name = campo.name.replace(/itens\[\d+\]/, `itens[${i}]`);
            });
        });
    }

    atualizarTotal();
</script>
@endpush
