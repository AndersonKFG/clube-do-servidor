<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BuscaController extends Controller
{
    /**
     * Busca um usuário pelo CPF exato.
     */
    public function buscarUsuarioCpf(Request $request)
    {
        
        $cpfLimpo = preg_replace('/\D/', '', $request->input('cpf', ''));

        $validator = Validator::make(['cpf' => $cpfLimpo], [
            'cpf' => [new \App\Rules\CpfValidationRule]
        ]);

        if (!$validator->fails()) {
            $usuario = User::where('cpf', $cpfLimpo)->first();
            if ($usuario) {
                return response()->json(['encontrado' => true, 'nome' => $usuario->complete_name]);
            }
            return response()->json(['encontrado' => false, 'erro' => 'Usuário não encontrado']);
        }

        return response()->json(['encontrado' => false, 'erro' => 'CPF inválido']);
    }

    /**
     * Busca empresas por termo de pesquisa.
     */
    public function buscarEmpresa(Request $request)
    {
        $termo = trim($request->input('q', ''));

        if (strlen($termo) >= 2) {
            $palavras = explode(' ', $termo);
            $query = Empresa::where('ativa', true);

            foreach ($palavras as $palavra) {
                $query->where(function ($q) use ($palavra) {
                    // Agrupamento lógico OR
                    $q->where('nome_empresa', 'like', "%{$palavra}%")
                      ->orWhere('razao_social', 'like', "%{$palavra}%");
                });
            }

            $empresas = $query->orderBy('nome_empresa')->limit(10)->get();

            $resultados = $empresas->map(function ($e) {
                return ['id' => $e->id, 'nome' => $e->nome_empresa];
            });

            return response()->json(['empresas' => $resultados]);
        }

        return response()->json(['empresas' => []]);
    }
}