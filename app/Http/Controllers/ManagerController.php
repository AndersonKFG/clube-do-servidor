<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LogAcao;
use App\Models\Empresa;

class ManagerController extends Controller
{
    public function adicionarManager(Request $request)
    {
        abort_if(!auth()->user()->is_superuser, 403, 'Acesso negado.');

        $request->validate([
            'cpf' => ['required', 'string', new \App\Rules\CpfValidationRule],
        ]);

        $cpfLimpo = preg_replace('/\D/', '', $request->cpf);
        $user = User::where('cpf', $cpfLimpo)->first();

        if (!$user) {
            return back()->with('error', 'Usuário não encontrado na base de dados.');
        }

        if ($user->is_manager) {
            return back()->with('error', 'Este usuário já é um Manager.');
        }

        $user->is_manager = true;
        $user->save();

        LogAcao::registrar('MANAGER_PROMOVIDO', "Concedeu privilégios de Manager ao usuário {$user->complete_name} (CPF: {$user->cpf}).");

        return back()->with('success', "Usuário {$user->complete_name} promovido a Manager com sucesso!");
    }

    public function removerManager(Request $request)
    {
        abort_if(!auth()->user()->is_superuser, 403, 'Acesso negado.');

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->is_superuser) {
            return back()->with('error', 'Não é possível remover os privilégios de um SuperUser nativo.');
        }

        $user->is_manager = false;
        $user->save();

        LogAcao::registrar('MANAGER_REBAIXADO', "Revogou privilégios de Manager do usuário {$user->complete_name} (CPF: {$user->cpf}).");

        return back()->with('success', "Privilégios de Manager removidos do usuário {$user->complete_name}.");
    }

    public function deletarUsuario(Request $request)
    {
        abort_if(!auth()->user()->is_superuser, 403, 'Acesso negado.');

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'O SuperUser não pode inativar a própria conta.');
        }

        $user->delete();

        LogAcao::registrar('USUARIO_DELETADO', "Realizou exclusão lógica do usuário {$user->complete_name} (CPF: {$user->cpf}).");

        return back()->with('success', "Usuário {$user->complete_name} inativado do sistema com sucesso!");
    }

    public function atualizarUsuario(Request $request)
    {
        abort_if(!auth()->user()->is_superuser, 403, 'Acesso negado.');

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'complete_name' => 'required|string|max:255',
            'cpf' => ['required', 'string', new \App\Rules\CpfValidationRule],
            'email' => 'required|email',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->complete_name = $request->complete_name;
        $user->cpf = preg_replace('/\D/', '', $request->cpf);
        $user->email = $request->email;
        $user->phone = preg_replace('/\D/', '', $request->phone ?? '');
        $user->enrollment = $request->enrollment;
        $user->contract_type = $request->contract_type;
        
        $mudancas = [];
        foreach ($user->getDirty() as $campo => $novoValor) {
            $valorAntigo = $user->getOriginal($campo);
            $mudancas[] = "$campo de '$valorAntigo' para '$novoValor'";
        }
        $textoMudancas = count($mudancas) > 0 ? " Alterações: " . implode('; ', $mudancas) : " (Nenhuma alteração real).";

        $user->save();

        LogAcao::registrar('USUARIO_EDITADO_SUPERUSER', "Editou todas as informações do usuário {$user->complete_name} (ID: {$user->id})." . $textoMudancas);

        return back()->with('success', "Informações do usuário {$user->complete_name} atualizadas com sucesso!");
    }

    public function deletarEmpresa(Request $request)
    {
        abort_if(!auth()->user()->is_superuser, 403, 'Acesso negado.');

        $request->validate([
            'empresa_id' => 'required|exists:empresas,id',
        ]);

        $empresa = Empresa::findOrFail($request->empresa_id);
        $empresa->delete();

        LogAcao::registrar('EMPRESA_DELETADA', "Realizou exclusão lógica da empresa {$empresa->nome_empresa} (CNPJ: {$empresa->cnpj}).");

        return back()->with('success', "Empresa {$empresa->nome_empresa} encerrada e inativada com sucesso!");
    }
}
