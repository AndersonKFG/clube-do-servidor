<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CarteirinhaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Barryvdh\DomPDF\Facade\Pdf;

class CarteirinhaController extends Controller
{
    protected $carteirinhaService;

    public function __construct(CarteirinhaService $carteirinhaService)
    {
        $this->carteirinhaService = $carteirinhaService;
    }

    public function gerar(Request $request)
    {
        $this->carteirinhaService->gerarNovaCarteirinha(Auth::user());
        \App\Models\LogAcao::registrar('CARTEIRINHA_GERADA', "O usuário emitiu/reemitiu sua própria Carteirinha Digital.");
        return redirect()->route('dashboard')->withFragment('carteirinha')->with('success', 'A sua Carteirinha Digital foi emitida com sucesso!');
    }

    public function apagar(Request $request)
    {
        abort_if(!auth()->user()->is_manager, 403, 'Acesso negado.');

        $user = User::findOrFail($request->input('user_id'));
        $this->carteirinhaService->apagarCarteirinha($user);

        \App\Models\LogAcao::registrar('CARTEIRINHA_APAGADA', "Excluiu a carteirinha digital de {$user->complete_name} (CPF: {$user->cpf}).");

        return redirect()->route('dashboard')->withFragment('admin-usuarios')->with('success', "A carteirinha de {$user->complete_name} foi excluída. O servidor já pode emitir uma nova via.");
    }

    public function alterarRestricoes(Request $request)
    {
        abort_if(!auth()->user()->is_manager, 403, 'Acesso negado.');

        $user = User::findOrFail($request->input('user_id'));
        $user->pode_emitir_carteirinha = $request->boolean('pode_emitir');
        $user->carteirinha_bloqueada = $request->boolean('carteirinha_bloqueada');
        
        $mudancas = [];
        foreach ($user->getDirty() as $campo => $novoValor) {
            $valorAntigo = $user->getOriginal($campo);
            $mudancas[] = "$campo de '".($valorAntigo?'Sim':'Não')."' para '".($novoValor?'Sim':'Não')."'";
        }
        $textoMudancas = count($mudancas) > 0 ? " Alterações: " . implode('; ', $mudancas) : " (Nenhuma alteração real).";
        
        $user->save();

        \App\Models\LogAcao::registrar('RESTRICOES_CARTEIRINHA', "Atualizou restrições da carteirinha de {$user->complete_name} (CPF: {$user->cpf})." . $textoMudancas);

        return redirect()->route('dashboard')->withFragment('admin-usuarios')->with('success', "As restrições de {$user->complete_name} foram atualizadas com sucesso!");
    }

    public function validarPublica(Request $request, $uuid)
    {
        // 1. Rate Limiting Nativo do Laravel (Anti-Bot)
        $key = 'validar-carteirinha:' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response(view('core.validar_carteirinha_html')->with('error', 'Acesso bloqueado por excesso de requisições. Tente novamente em 1 minuto.'), 429);
        }
        RateLimiter::hit($key, 60); // 60 segundos de bloqueio

        // 2. Busca e Validação
        $servidor = User::where('carteirinha_uuid', $uuid)->first();

        if (!$servidor) {
            return response(view('core.validar_carteirinha_html')->with('error', 'Carteirinha Inválida ou Não Encontrada.'), 404);
        }

        if ($servidor->carteirinha_bloqueada) {
            return response(view('core.validar_carteirinha_html')->with('error', 'Carteirinha Inválida: Este vínculo foi suspenso ou bloqueado pela administração.'), 403);
        }

        return view('core.validar_carteirinha_html', compact('servidor'));
    }

    public function leitorScanner()
    {
        // Qualquer servidor autenticado pode escanear a carteirinha de outro
        return view('core.leitor_qrcode');
    }

    public function validarScanner($uuid)
    {
        $servidor = User::where('carteirinha_uuid', $uuid)->first();

        if (!$servidor) {
            return response(view('core.validar_carteirinha_resultado')->with('error', 'Carteirinha Inválida ou Não Encontrada.'), 404);
        }

        if ($servidor->carteirinha_bloqueada) {
            return response(view('core.validar_carteirinha_resultado')->with('error', 'Carteirinha Bloqueada!'), 403);
        }

        return view('core.validar_carteirinha_resultado', compact('servidor'));
    }

    public function verPreview()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Verifica se o usuário tem a carteirinha gerada e se o arquivo realmente existe no disco
        if (!$user->carteirinha_preview || !Storage::exists($user->carteirinha_preview)) {
            abort(404, 'Carteirinha não encontrada.');
        }

        // Retorna a imagem direto do storage privado para a tela
        return response()->file(Storage::path($user->carteirinha_preview));
    }
}