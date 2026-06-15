<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('users.password_reset');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $authService = app(\App\Services\AuthService::class);
        $throttleResponse = $authService->validatePasswordResetThrottle($request);
        
        if ($throttleResponse !== true) {
            return $throttleResponse;
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return redirect()->route('login')->with('success', 'Um e-mail de recuperação de senha foi enviado com sucesso! Verifique sua caixa de entrada.');
        }

        return back()->withErrors(['email' => 'Não encontramos nenhum usuário com esse e-mail.']);
    }
}
