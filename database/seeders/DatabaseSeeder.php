<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Empresa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MapeamentoVinculoSeeder::class,
            MapeamentoSecretariaSeeder::class,
        ]);

        // 1. Cria um gestor padrão para você testar (Aprovador)
        $gestor = User::factory()->create([
            'complete_name' => 'Anderson Kauan Ferreira Goveia',
            'email' => 'admin@egpc.caruaru.br', // Email fixo pra você logar
            'cpf' => '00000000000',
            'password' => bcrypt('12345678'),
            'is_manager' => true,
            'is_superuser' => true,
            'agency' => 'ESCOLA DE GOVERNO DE CARUARU (EGPC)',
            'contract_type' => 'EFETIVO'
        ]);

        // 2. Cria 50 servidores/usuários aleatórios
        $servidores = User::factory(50)->create();

        // 3. Cria 20 Empresas, distribuindo os donos entre os servidores criados
        // e definindo que o nosso gestor foi quem aprovou o convênio.
        Empresa::factory(20)->create([
            'proprietario_id' => function () use ($servidores) {
                // Pega um ID aleatório dos servidores recém-criados
                return $servidores->random()->id; 
            },
            'aprovada_por_id' => $gestor->id, 
        ]);
    }
}