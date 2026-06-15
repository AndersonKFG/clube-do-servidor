<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'cpf' => fake()->unique()->numerify('###########'), // 11 dígitos garantidos
            'complete_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('password'), // Todos terão a senha 'password'
            'phone' => fake()->numerify('###########'), // 11 dígitos
            'selfie' => null,
            'contract_type' => fake()->randomElement(['EFETIVO', 'COMISSIONADO', 'CONTRATADO', 'ESTAGIÁRIO']),
            'carteirinha_digital' => null,
            'carteirinha_preview' => null,
            'carteirinha_uuid' => null,
            'card_number' => fake()->unique()->numerify('########'), // 8 dígitos
            'enrollment' => fake()->randomNumber(5, true),
            'termo_acceptance_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'agency' => fake()->randomElement([
                'SECRETARIA DE ADMINISTRAÇÃO', 
                'ESCOLA DE GOVERNO', 
                'SECRETARIA DE SAÚDE', 
                'URB'
            ]),
            'pode_emitir_carteirinha' => true,
            'carteirinha_bloqueada' => false,
            'is_manager' => fake()->boolean(10), // 10% de chance de ser gestor
            'remember_token' => Str::random(10),
        ];
    }
}