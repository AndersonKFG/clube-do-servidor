<?php

namespace Database\Factories;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmpresaFactory extends Factory
{
    protected $model = Empresa::class;

    public function definition(): array
    {
        return [
            'cnpj' => fake()->unique()->numerify('##############'), // 14 dígitos
            'nome_empresa' => fake()->company(),
            'razao_social' => fake()->company() . ' LTDA',
            'proprietario_id' => User::factory(), // Fallback de segurança
            'descricao_empresa' => fake()->realText(200),
            // 'data_cadastro' é preenchido pelo useCurrent() no banco
            'ativa' => fake()->boolean(80), // 80% de chance de já estar ativa
            'data_fim_convenio' => fake()->dateTimeBetween('now', '+2 years'),
            'produtos_com_desconto' => fake()->sentence(),
            'percentual_desconto_maximo' => fake()->numberBetween(5, 50),
            'categoria' => fake()->randomElement(['educacao', 'saude', 'lazer', 'servicos']), // Respeitando o varchar(20)
            'logo' => null,
            'banner' => null,
            'data_aprovada' => fake()->dateTimeBetween('-6 months', 'now'),
            'aprovada_por_id' => null, // O Seeder vai cuidar disso
        ];
    }
}