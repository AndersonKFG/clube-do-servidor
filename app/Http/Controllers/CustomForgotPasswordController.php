<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Models\User;

class CustomForgotPasswordController extends Controller
{
    public function sendResetLinkViaCpf(Request $request)
    {
        $request->validate([
            'cpf' => ['required', new \App\Rules\CpfValidationRule]
        ]);

        $cpfLimpo = preg_replace('/\D/', '', $request->cpf);
        $user = User::where('cpf', $cpfLimpo)->first();

        if (!$user) {
            return back()->withErrors(['cpf' => 'Não encontramos nenhum usuário com esse CPF.']);
        }

        // We use the email associated with this CPF
        $status = Password::broker()->sendResetLink(
            ['email' => $user->email]
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Um link de recuperação foi enviado para o e-mail cadastrado nesta conta.');
        }

        return back()->withErrors(['cpf' => __($status)]);
    }
}
