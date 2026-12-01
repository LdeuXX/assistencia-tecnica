{{--
    Um campo de formulário: rótulo, entrada, ajuda e mensagem de erro de validação.
    Preenche sozinho com old() (valor digitado antes do erro) ou com $valor (registro que está sendo editado).
    Uso: <x-ui.campo nome="cpf" rotulo="CPF" :valor="$cliente->cpf" obrigatorio coluna="col-md-4" placeholder="000.000.000-00" />
    Tipos: text (padrão), email, tel, number e textarea. Atributos extras (step, min, placeholder...) vão para o campo.
--}}
@props(['nome', 'rotulo', 'valor' => null, 'tipo' => 'text', 'obrigatorio' => false, 'ajuda' => null, 'coluna' => 'col-12', 'mono' => false])

@php
    $erro = $errors->has($nome);
    $descricao = trim(($ajuda ? "ajuda-$nome " : '') . ($erro ? "erro-$nome" : ''));
@endphp

<div class="{{ $coluna }}">
    <label for="{{ $nome }}" class="form-label">{{ $rotulo }}@if ($obrigatorio) <span aria-hidden="true">*</span><span class="visually-hidden">(obrigatório)</span>@endif</label>

    @if ($tipo === 'textarea')
        <textarea id="{{ $nome }}" name="{{ $nome }}" rows="3"
                  {{ $attributes->class(['form-control', 'is-invalid' => $erro, 'mono' => $mono]) }}
                  @if ($descricao) aria-describedby="{{ $descricao }}" @endif>{{ old($nome, $valor) }}</textarea>
    @else
        <input type="{{ $tipo }}" id="{{ $nome }}" name="{{ $nome }}" value="{{ old($nome, $valor) }}"
               {{ $attributes->class(['form-control', 'is-invalid' => $erro, 'mono' => $mono]) }}
               @if ($descricao) aria-describedby="{{ $descricao }}" @endif>
    @endif

    @error($nome)
        <div class="invalid-feedback" id="erro-{{ $nome }}">{{ $message }}</div>
    @enderror
    @if ($ajuda)
        <div class="form-text" id="ajuda-{{ $nome }}">{{ $ajuda }}</div>
    @endif
</div>
