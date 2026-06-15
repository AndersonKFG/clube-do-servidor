<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use App\Models\User;
use App\Models\AdesaoAntiga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Exibe a tela unificada de acesso (Slides).
     */
    public function acessar(Request $request)
    {
        if (Auth::check()) {
            return redirect()->intended(route('dashboard'));
        }

        return view('users.acesso');
    }

    /**
     * API para verificar o status do CPF inserido.
     */
    public function verificarCpf(Request $request)
    {
        $cpfLimpo = preg_replace('/\D/', '', $request->input('cpf'));

        $validationCpfPause = False;

        if (!$validationCpfPause) {
            $validator = Validator::make(['cpf' => $cpfLimpo], [
                'cpf' => [new \App\Rules\CpfValidationRule]
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => 'CPF inválido'], 400);
            }
        }

        // Verifica na tabela principal (já tem conta)
        $user = User::where('cpf', $cpfLimpo)->first();
        if ($user) {
            return response()->json([
                'status' => 'registered',
                'nome' => $user->complete_name
            ]);
        }

        // Verifica na base antiga
        $adesaoAntiga = AdesaoAntiga::where('cpf', $cpfLimpo)->first();
        if ($adesaoAntiga) {
            return response()->json([
                'status' => 'old',
                'nome' => $adesaoAntiga->nome
            ]);
        }

        // Novo usuário
        return response()->json([
            'status' => 'new'
        ]);
    }

    /**
     * API para verificar se o e-mail já está em uso.
     */
    public function verificarEmail(Request $request)
    {
        $email = $request->input('email');

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['error' => 'E-mail inválido'], 400);
        }

        $emUso = User::where('email', $email)->exists();

        return response()->json([
            'em_uso' => $emUso
        ]);
    }

    /**
     * Processa o Login via requisição AJAX (Novo fluxo em Slides).
     */
    public function acessarLogin(Request $request)
    {
        $cpfLimpo = preg_replace('/\D/', '', $request->input('username'));

        $validationCpfPause = False;
        
        if (!$validationCpfPause) {
            $validator = Validator::make(['cpf' => $cpfLimpo], [
                'cpf' => [new \App\Rules\CpfValidationRule]
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'CPF inválido matematicamente.'
                ]);
            }
        }

        $throttleKey = 'login_attempts:' . $cpfLimpo . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'success' => false,
                'message' => 'Muitas tentativas de login. Tente novamente em ' . ceil($seconds / 60) . ' minutos.'
            ]);
        }

        $senha = $request->input('password');

        $credenciais = [
            'cpf'      => $cpfLimpo,
            'password' => $senha
        ];

        if (Auth::attempt($credenciais)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            \App\Models\LogAcao::registrar('LOGIN', 'Usuário efetuou login no sistema.');

            return response()->json([
                'success' => true,
                'redirect' => session()->pull('url.intended', route('dashboard'))
            ]);
        }

        RateLimiter::hit($throttleKey, 3600);

        return response()->json([
            'success' => false,
            'message' => 'CPF ou senha inválidos.'
        ]);
    }

    /**
     * Processa a criação de conta via AJAX (Novo fluxo em Slides).
     */
    public function acessarRegistrar(Request $request)
    {
        // Usa o validator customizado do RegisterRequest, adaptando para JSON
        $validator = Validator::make($request->all(), [
            'cpf'           => ['required', 'string', new \App\Rules\CpfValidationRule, 'unique:users,cpf'],
            'password'      => ['required', 'string', 'min:6'],
            'complete_name' => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'unique:users,email'],
            'selfie'        => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
            'phone'         => ['nullable', 'string', 'max:15'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        $validatedData = $validator->validated();
        
        // Limpa o CPF e Telefone (equivalente ao RegisterRequest passedValidation)
        $validatedData['cpf'] = preg_replace('/\D/', '', $validatedData['cpf']);
        $validatedData['phone'] = $validatedData['phone'] ? preg_replace('/\D/', '', $validatedData['phone']) : null;
        $validatedData['contract_type'] = null; // Default

        $resultado = $this->authService->registerUser(
            $validatedData,
            $request->file('selfie')
        );

        Auth::login($resultado['user']);

        \App\Models\LogAcao::registrar('NOVO_CADASTRO', 'Usuário realizou um novo cadastro no sistema.');

        if ($resultado['is_servidor']) {
            // Em AJAX, não podemos retornar view diretamente no JSON para renderizar uma página nova.
            // Para o vínculo de servidor, redirecionaremos para a view 'users.sucesso_vinculo' em uma rota GET normal ou renderizamos lá mesmo
            // Mas o fluxo atual prevê redirect para 'dashboard' se não for, e 'sucesso_vinculo' se for
            // O ideal é redirecionar para uma rota que mostre a view de sucesso
            session()->flash('base_oficial_sucesso', $resultado['base_oficial']);
            return response()->json([
                'success' => true,
                'redirect' => route('dashboard') // Mudaremos para que a view de sucesso seja mostrada ou no dashboard ou em rota própria
            ]);
        }

        session()->flash('info', 'Conta criada com sucesso! Você não foi localizado na base oficial de servidores.');
        
        return response()->json([
            'success' => true,
            'redirect' => route('dashboard')
        ]);
    }

    /**
     * Encerra a sessão do usuário.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
