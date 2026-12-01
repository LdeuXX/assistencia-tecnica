{{--
    Chip de status da ordem de serviço, com o LED na cor do status.
    Uso: <x-ui.status :status="$ordem->status" :texto="$ordem->status_texto" />
--}}
@props(['status', 'texto'])

@php
    // chave gravada no banco => sufixo da classe CSS (.chip--aberta, .chip--andamento...)
    $classe = ['aberta' => 'aberta', 'em_andamento' => 'andamento', 'concluida' => 'concluida', 'cancelada' => 'cancelada'][$status] ?? 'plain';
@endphp

<span class="chip chip--{{ $classe }}">{{ $texto }}</span>
