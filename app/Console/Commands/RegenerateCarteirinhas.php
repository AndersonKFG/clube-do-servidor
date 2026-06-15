<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\CarteirinhaService;

class RegenerateCarteirinhas extends Command
{
    protected $signature = 'carteirinha:regenerate3';
    protected $description = 'Regen';

    public function handle(CarteirinhaService $service)
    {
        $user = User::where('cpf', '04665447403')->first();
        if ($user) {
            $service->gerarNovaCarteirinha($user);
            $this->info("Regenerado para: {$user->cpf}");
        } else {
            $this->error("Usuario n encontrado");
        }
    }
}
