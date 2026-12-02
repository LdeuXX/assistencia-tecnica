<?php

use App\Http\Controllers\AparelhoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\TecnicoController;
use App\Models\Aparelho;
use App\Models\Cliente;
use App\Models\OrdemServico;
use App\Models\Servico;
use App\Models\Tecnico;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Página inicial: totais, ordens por status e as 4 últimas ordens.
Route::get('/', function () {
    // ['aberta' => 3, 'concluida' => 6, ...]
    $porStatus = OrdemServico::select('status', DB::raw('count(*) as total'))
        ->groupBy('status')
        ->pluck('total', 'status');

    // A mais recente vira a etiqueta em destaque.
    $ultimas = OrdemServico::with(['cliente', 'aparelho', 'tecnico', 'servicos'])
        ->latest('id')
        ->take(4)
        ->get();

    return view('home', [
        'totais' => [
            'clientes' => Cliente::count(),
            'aparelhos' => Aparelho::count(),
            'servicos' => Servico::count(),
            'tecnicos' => Tecnico::count(),
        ],
        'porStatus' => $porStatus,
        'totalOrdens' => $porStatus->sum(),
        'ultimas' => $ultimas,
        'ultima' => $ultimas->first(),
    ]);
})->name('home');

// Só as Ordens de Serviço têm a tela de detalhes (show).
Route::resource('clientes', ClienteController::class)->except('show');
Route::resource('aparelhos', AparelhoController::class)->except('show');
Route::resource('servicos', ServicoController::class)->except('show');
Route::resource('tecnicos', TecnicoController::class)->except('show');

// parameters() evita o singular errado que o Laravel deriva de "ordens".
Route::resource('ordens', OrdemServicoController::class)->parameters(['ordens' => 'ordem']);
