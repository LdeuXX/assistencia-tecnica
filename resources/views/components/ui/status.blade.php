{{-- Chip de status da OS (LED na cor do status) --}}
@props(['status', 'texto'])

@php
    // status do banco => sufixo de .chip--*
    $classe = ['aberta' => 'aberta', 'em_andamento' => 'andamento', 'concluida' => 'concluida', 'cancelada' => 'cancelada'][$status] ?? 'plain';
@endphp

<span class="chip chip--{{ $classe }}">{{ $texto }}</span>
