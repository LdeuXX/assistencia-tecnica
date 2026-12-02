{{-- Campo de formulário: rótulo, entrada, ajuda e erro. Valor = old() ou $valor. Atributos extras vão para o campo. --}}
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
