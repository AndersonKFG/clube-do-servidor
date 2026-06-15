<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VendaController extends Controller
{
    public function registrar(Request $request)
    {
        if ($request->isMethod('post')) {
            $empresa = Empresa::where('id', $request->input('empresa_id'))->where('ativa', true)->firstOrFail();

            $limpa_moeda = function ($valor) {
                if (!$valor) return 0.0;
                $numero_limpo = preg_replace('/[^\d,]/', '', $valor);
                return (float) str_replace(',', '.', $numero_limpo);
            };

            $valor_orig = $limpa_moeda($request->input('valor_original'));
            $valor_pag = $limpa_moeda($request->input('valor_pago'));

            if ($valor_pag >= $valor_orig) {
                return back()->with('error', "O valor pago não pode ser maior ou igual ao valor original da compra.");
            }

            $percentual_desconto = (($valor_orig - $valor_pag) / $valor_orig) * 100;

            if ($percentual_desconto < 5) {
                return back()->with('error', "O Clube requisita que as lojas forneçam no mínimo 5% de desconto. Por favor, recalcule.");
            }

            $venda = Venda::create([
                'servidor_id' => Auth::id(),
                'empresa_id' => $empresa->id,
                'valor_total' => $valor_orig,
                'valor_pago' => $valor_pag,
                'descricao' => $request->input('descricao'),
                'status' => 'pendente',
                'token_validacao' => Str::uuid()->toString(),
            ]);

            return redirect()->route('venda.venda_qrcode', ['token' => $venda->token_validacao]);
        }

        return view('core.registrar_venda');
    }

    public function qrcode($token)
    {
        $venda = Venda::where('token_validacao', $token)->where('servidor_id', Auth::id())->firstOrFail();

        if ($venda->status !== 'pendente') {
            return redirect()->route('hub');
        }

        // diffInSeconds nativo do Carbon (Laravel)
        $segundosPassados = $venda->data_registro->diffInSeconds(now());
        $tempoRestante = max(600 - $segundosPassados, 0); // 10 minutos (600s)

        if ($tempoRestante <= 0) {
            $venda->update(['status' => 'expirada']);
            return redirect()->route('hub')->with('error', "O tempo limite de 10 minutos para validar esta compra expirou.");
        }

        $url_validacao = route('venda.validar_venda', ['token' => $venda->token_validacao]);
        $percentual_desconto = $venda->valor_total > 0 ? (int)((($venda->valor_total - $venda->valor_pago) / $venda->valor_total) * 100) : 0;

        return view('core.venda_qrcode', [
            'venda' => $venda,
            'url_validacao' => $url_validacao,
            'segundos_restantes' => $tempoRestante,
            'percentual_desconto' => $percentual_desconto
        ]);
    }

    public function validarView(Request $request, $token)
    {
        $venda = Venda::where('token_validacao', $token)->firstOrFail();
        $user = Auth::user();

        // Controle de Acesso (IDOR)
        $is_owner = $venda->empresa->proprietario_id === $user->id;
        $is_worker = $user->empresasTrabalho()->where('empresas.id', $venda->empresa_id)->exists();
        $is_admin = $user->is_manager;

        if (!$is_owner && !$is_worker && !$is_admin) {
            return redirect()->route('hub')->with('error', "❌ Acesso Negado: Esta venda pertence a outra empresa.");
        }

        if ($venda->status !== 'pendente') {
            return redirect()->route('hub')->with('warning', "Esta venda não está mais pendente. Status: {$venda->status}");
        }

        if ($request->isMethod('post')) {
            $acao = $request->input('acao');

            if ($acao === 'aprovar') {
                $venda->update([
                    'status' => 'aprovada',
                    'data_validacao' => now(),
                    'validado_por_id' => $user->id
                ]);
                \App\Models\LogAcao::registrar('VENDA_APROVADA', "Aprovou a venda {$venda->id} da empresa {$venda->empresa->nome_empresa} para o servidor {$venda->servidor->complete_name}.");
                return redirect()->route('hub')->with('success', "✅ Venda aprovada com sucesso!");
            } elseif ($acao === 'recusar') {
                $venda->update([
                    'status' => 'recusada',
                    'data_validacao' => now(),
                    'validado_por_id' => $user->id
                ]);
                \App\Models\LogAcao::registrar('VENDA_RECUSADA', "Recusou a venda {$venda->id} da empresa {$venda->empresa->nome_empresa}.");
                return redirect()->route('hub')->with('error', "❌ Venda recusada e cancelada.");
            }
        }

        $percentual_desconto = $venda->valor_total > 0 ? (int)((($venda->valor_total - $venda->valor_pago) / $venda->valor_total) * 100) : 0;
        return view('core.validar_venda', compact('venda', 'percentual_desconto'));
    }

    public function checkStatus($token)
    {
        $venda = Venda::where('token_validacao', $token)->where('servidor_id', Auth::id())->firstOrFail();
        return response()->json(['status' => $venda->status]);
    }

    public function leitorScanner()
    {
        $user = Auth::user();
        $is_lojista = Empresa::where('proprietario_id', $user->id)->exists() || $user->empresasTrabalho()->exists();
        
        if (!$is_lojista && !$user->is_manager) {
            return redirect()->route('hub')->with('error', "Acesso negado. Apenas lojistas podem usar o leitor.");
        }

        return view('core.leitor_qrcode');
    }
}