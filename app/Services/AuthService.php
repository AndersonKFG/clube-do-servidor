<?php

namespace App\Services;

use App\Models\User;
use App\Models\BaseServidoresOficial;
use App\Services\UploadPathService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class AuthService
{
    /**
     * Processa o registro do usuário conforme as regras da prefeitura.
     */
    public function registerUser(array $data, ?UploadedFile $selfieFile): array
    {
        // Cria a instância na memória (Equivalente ao commit=False)
        $user = new User();
        $user->cpf = $data['cpf'];
        $user->complete_name = $data['complete_name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;
        
        // Aplica o hash criptográfico nativo do Laravel (Equivalente ao set_password)
        $user->password = Hash::make($data['password']);

        // Processa o upload da foto se ela existir
        if ($selfieFile) {
            $caminho = UploadPathService::caminhoSelfieServidor($user->cpf, $selfieFile->getClientOriginalName());
            
            // Removido o disk('public'). Agora ele usa o disco local/privado padrão!
            Storage::putFileAs(dirname($caminho), $selfieFile, basename($caminho));
            
            $user->selfie = $caminho;
        }

        // Consulta a base oficial importada do RH
        $baseOficial = BaseServidoresOficial::where('cpf', $user->cpf)->first();

        if ($baseOficial) {
            // É SERVIDOR: Herda os dados funcionais do RH de forma compulsória
            $user->enrollment = $baseOficial->matricula;
            $user->agency = $baseOficial->secretaria;
            $user->contract_type = $baseOficial->vinculo;
            $user->save();

            return [
                'user' => $user,
                'is_servidor' => true,
                'base_oficial' => $baseOficial
            ];
        }

        // NÃO É SERVIDOR: Força conta comum
        $user->contract_type = 'nao_servidor';
        $user->save();

        return [
            'user' => $user,
            'is_servidor' => false,
            'base_oficial' => null
        ];
    }

    public function validatePasswordResetThrottle(\Illuminate\Http\Request $request)
    {
        $email = $request->input('email');
        
        $userExists = User::where('email', $email)->exists();

        if ($userExists) {
            $globalKey = 'reset_senha_global';
            if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($globalKey, 300)) {
                return back()->withErrors([
                    'email' => 'Sistema de recuperação de senhas temporariamente indisponível. Por favor, entre em contato via WhatsApp para recuperar sua senha.'
                ]);
            }

            $userKey = 'reset_senha_user_' . $email;
            if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($userKey, 2)) {
                $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($userKey);
                return back()->withErrors([
                    'email' => 'Você solicitou muitas recuperações de senha. Tente novamente em ' . ceil($seconds / 60) . ' minutos ou entre em contato pelo WhatsApp.'
                ]);
            }

            \Illuminate\Support\Facades\RateLimiter::hit($globalKey, 86400); // 24 horas
            \Illuminate\Support\Facades\RateLimiter::hit($userKey, 300); // 5 minutos
        }

        return true; 
    }
}