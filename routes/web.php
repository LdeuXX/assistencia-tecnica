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
use Illuminate\Support\Facades\Route;

// Página inicial com os totais do sistema.
Route::get('/', function () {
    return view('home', [
        'totais' => [
            'Clientes' => Cliente::count(),
            'Aparelhos' => Aparelho::count(),
            'Serviços' => Servico::count(),
            'Técnicos' => Tecnico::count(),
            'Ordens de serviço' => OrdemServico::count(),
        ],
    ]);
})->name('home');

/*
|--------------------------------------------------------------------------
| CRUDs
|--------------------------------------------------------------------------
| Cada integrante mexe só na sua própria linha (evita conflito no Git).
| Descomente a sua linha quando o seu controller e as suas views estiverem prontas.
| O ->except('show') tira a rota de "ver detalhes", que só as Ordens de Serviço usam.
*/

// Eduardo
Route::resource('clientes', ClienteController::class)->except('show');

// Cristiano
// Route::resource('aparelhos', AparelhoController::class)->except('show');

// Inacio
// Route::resource('servicos', ServicoController::class)->except('show');
// Route::resource('tecnicos', TecnicoController::class)->except('show');

// Vinícius (o plural "ordens" precisa do parameters(), senão o Laravel erra o singular)
// Route::resource('ordens', OrdemServicoController::class)->parameters(['ordens' => 'ordem']);
