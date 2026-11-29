<?php

namespace Database\Seeders;

use App\Models\Aparelho;
use App\Models\Cliente;
use App\Models\OrdemServico;
use App\Models\Servico;
use App\Models\Tecnico;
use Illuminate\Database\Seeder;

/**
 * Dados de exemplo para testar o sistema.
 * Rodar com: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $joao = Cliente::create(['nome' => 'João Silva', 'cpf' => '111.111.111-11', 'telefone' => '(33) 99999-0001', 'email' => 'joao@email.com', 'endereco' => 'Rua das Flores, 100']);
        $maria = Cliente::create(['nome' => 'Maria Souza', 'cpf' => '222.222.222-22', 'telefone' => '(33) 99999-0002', 'email' => 'maria@email.com', 'endereco' => 'Av. Central, 250']);
        $carlos = Cliente::create(['nome' => 'Carlos Pereira', 'cpf' => '333.333.333-33', 'telefone' => '(33) 99999-0003']);

        $iphone = Aparelho::create(['cliente_id' => $joao->id, 'tipo' => 'celular', 'marca' => 'Apple', 'modelo' => 'iPhone 11', 'imei_serie' => '356938035643809', 'cor' => 'Preto']);
        $galaxy = Aparelho::create(['cliente_id' => $maria->id, 'tipo' => 'celular', 'marca' => 'Samsung', 'modelo' => 'Galaxy A54', 'imei_serie' => '490154203237518', 'cor' => 'Verde']);
        Aparelho::create(['cliente_id' => $carlos->id, 'tipo' => 'notebook', 'marca' => 'Dell', 'modelo' => 'Inspiron 15', 'imei_serie' => 'DL-8842-A1', 'cor' => 'Prata']);

        $tela = Servico::create(['nome' => 'Troca de tela', 'descricao' => 'Substituição do display e touch', 'preco' => 350.00]);
        $bateria = Servico::create(['nome' => 'Troca de bateria', 'descricao' => 'Bateria nova com garantia', 'preco' => 120.00]);
        $formatacao = Servico::create(['nome' => 'Formatação e backup', 'preco' => 80.00]);
        Servico::create(['nome' => 'Diagnóstico', 'preco' => 50.00]);

        $pedro = Tecnico::create(['nome' => 'Pedro Almeida', 'telefone' => '(33) 98888-0001', 'especialidade' => 'Hardware e telas']);
        $ana = Tecnico::create(['nome' => 'Ana Ribeiro', 'telefone' => '(33) 98888-0002', 'especialidade' => 'Software e baterias']);

        // Ordem de serviço 1: João, iPhone, com 2 serviços
        $os1 = OrdemServico::create([
            'cliente_id' => $joao->id, 'aparelho_id' => $iphone->id, 'tecnico_id' => $pedro->id,
            'status' => 'concluida', 'data_entrada' => '2026-11-20', 'data_conclusao' => '2026-11-21',
            'observacoes' => 'Tela trincada e bateria descarregando rápido.',
        ]);
        $os1->servicos()->attach($tela->id, ['quantidade' => 1, 'preco_unitario' => $tela->preco]);
        $os1->servicos()->attach($bateria->id, ['quantidade' => 1, 'preco_unitario' => $bateria->preco]);

        // Ordem de serviço 2: Maria, Galaxy, ainda em andamento
        $os2 = OrdemServico::create([
            'cliente_id' => $maria->id, 'aparelho_id' => $galaxy->id, 'tecnico_id' => $ana->id,
            'status' => 'em_andamento', 'data_entrada' => '2026-11-27',
            'observacoes' => 'Aparelho lento e travando.',
        ]);
        $os2->servicos()->attach($formatacao->id, ['quantidade' => 1, 'preco_unitario' => $formatacao->preco]);
    }
}
