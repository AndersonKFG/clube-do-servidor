<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmpresaController extends Controller
{
    /**
     * Processa o pré-cadastro da empresa.
     */
    public function cadastrar(Request $request)
    {
        abort_if(!auth()->user()->is_manager, 403, 'Acesso negado.');

        $request->validate([
            'cnpj' => 'required|string', 
            'cpf_dono' => ['required', 'string', new \App\Rules\CpfValidationRule],
        ]);
        
        $cnpjLimpo = preg_replace('/[^a-zA-Z0-9]/', '', $request->input('cnpj'));
        $cpfLimpo = preg_replace('/\D/', '', $request->input('cpf_dono'));
        $nomeFantasia = $request->input('nome_fantasia');

        if (Empresa::where('cnpj', strtoupper($cnpjLimpo))->exists()) {
            return back()->with('error', "Erro: Este CNPJ já está cadastrado no sistema.");
        }

        $dono = User::where('cpf', $cpfLimpo)->first();

        if (!$dono) {
            return back()->with('error', "Erro: Não existe nenhum usuário cadastrado com este CPF para ser o dono da empresa.");
        }

        // REGRA DA PREFEITURA: Servidor não pode ser dono
        if ($dono->contract_type !== 'nao_servidor') {
            return back()->with('error', "Conflito de Vínculo: O usuário {$dono->complete_name} está cadastrado como servidor e não pode ser proprietário.");
        }

        Empresa::create([
            'cnpj' => strtoupper($cnpjLimpo),
            'proprietario_id' => $dono->id,
            'nome_empresa' => 'Pendente de preenchimento do lojista',
            'razao_social' => $nomeFantasia,
            'categoria' => $request->input('segmento'),
            'ativa' => false,
        ]);

        \App\Models\LogAcao::registrar('EMPRESA_CRIADA', "Pré-cadastrou a empresa '{$nomeFantasia}' (CNPJ: {$cnpjLimpo}).");

        return redirect()->route('dashboard')->withFragment('admin-empresas')->with('success', "Empresa '{$nomeFantasia}' pré-cadastrada com sucesso!");
    }

    /**
     * Motor Unificado: Processa tanto a edição do Admin quanto o preenchimento do Lojista
     */
    public function atualizar(Request $request)
    {
        $empresa = Empresa::findOrFail($request->input('empresa_id'));
        $user = Auth::user();

        // 1. Barreira de Segurança
        if (!$user->is_manager && $empresa->proprietario_id != $user->id) {
            return back()->with('error', "Acesso Negado: Você não tem permissão para editar os dados desta vitrine.");
        }

        // 2. Dados Exclusivos do Admin (Só salva se o usuário logado for Gestor)
        if ($user->is_manager) {
            $empresa->razao_social = $request->input('razao_social');
            $empresa->categoria = $request->input('segmento');
            $empresa->ativa = $request->boolean('ativa');
        }
        
        // 2.5 Dados Exclusivos SuperUser
        if ($user->is_superuser) {
            if ($request->filled('cnpj')) {
                $cnpjTratado = strtoupper(preg_replace('/\D/', '', $request->input('cnpj')));
                if (Empresa::where('cnpj', $cnpjTratado)->where('id', '!=', $empresa->id)->exists()) {
                    return back()->with('error', "Erro: O CNPJ {$cnpjTratado} já está em uso por outra empresa.");
                }
                $empresa->cnpj = $cnpjTratado;
            }
            if ($request->filled('novo_dono_cpf')) {
                $request->validate(['novo_dono_cpf' => [new \App\Rules\CpfValidationRule]]);
                
                $cpfTratado = preg_replace('/\D/', '', $request->input('novo_dono_cpf'));
                $novoDono = \App\Models\User::where('cpf', $cpfTratado)->first();
                if ($novoDono) {
                    $empresa->proprietario_id = $novoDono->id;
                } else {
                    return back()->with('error', "Erro: CPF {$request->input('novo_dono_cpf')} não encontrado no sistema. O proprietário não foi alterado.");
                }
            }
        }

        // Validação de Imagens para Proteção do Back-end
        $request->validate([
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        // 3. Dados Compartilhados da Vitrine (Ambos podem editar, mas Lojista foca no Nome Fantasia)
        if ($request->filled('nome_fantasia')) {
            $empresa->nome_empresa = $request->input('nome_fantasia');
        }
        $empresa->descricao_empresa = $request->input('descricao_empresa');
        $empresa->produtos_com_desconto = $request->input('produtos_com_desconto');
        $empresa->percentual_desconto_maximo = $request->filled('percentual_desconto_maximo') ? (int) $request->input('percentual_desconto_maximo') : null;
        
        // Novas Redes Sociais e Localizacao
        $empresa->whatsapp = $request->input('whatsapp');
        $empresa->instagram = $request->input('instagram');
        $empresa->site = $request->input('site');
        $empresa->localizacao = $request->input('localizacao');

        // 4. Upload de Imagens (Logo e Banner)
        if ($request->hasFile('logo')) {
            $caminho = \App\Services\UploadPathService::caminhoLogoEmpresa($empresa->cnpj, $request->file('logo')->getClientOriginalName());
            $request->file('logo')->storeAs(dirname($caminho), basename($caminho));
            $empresa->logo = $caminho;
        }

        if ($request->hasFile('banner')) {
            $caminho = \App\Services\UploadPathService::caminhoBannerEmpresa($empresa->cnpj, $request->file('banner')->getClientOriginalName());
            $request->file('banner')->storeAs(dirname($caminho), basename($caminho));
            $empresa->banner = $caminho;
        }

        $mudancas = [];
        foreach ($empresa->getDirty() as $campo => $novoValor) {
            if (in_array($campo, ['logo', 'banner'])) {
                $mudancas[] = "Atualizou $campo";
            } else {
                $valorAntigo = $empresa->getOriginal($campo);
                $mudancas[] = "$campo de '$valorAntigo' para '$novoValor'";
            }
        }
        $textoMudancas = count($mudancas) > 0 ? " Alterações: " . implode('; ', $mudancas) : " (Nenhuma alteração real).";

        $empresa->save();

        \App\Models\LogAcao::registrar('EMPRESA_ATUALIZADA', "Atualizou os dados da empresa '{$empresa->nome_empresa}' (ID: {$empresa->id})." . $textoMudancas);

        // Redireciona de volta para a aba certa dependendo de quem salvou
        $abaDestino = $user->is_manager ? 'admin-empresas' : 'minhas-empresas';
        return redirect()->route('dashboard')->withFragment($abaDestino)->with('success', "Os dados da empresa '{$empresa->nome_empresa}' foram atualizados com sucesso!");
    }

    /**
     * Processa a vinculação de um novo caixa à empresa.
     */
    public function vincularCaixa(Request $request)
    {
        $request->validate(['cpf_funcionario' => ['required', new \App\Rules\CpfValidationRule]]);

        $empresaQuery = Empresa::where('id', $request->input('empresa_id'));
        if (!Auth::user()->is_manager) {
            $empresaQuery->where('proprietario_id', Auth::id());
        }
        $empresa = $empresaQuery->firstOrFail();
        $cpfLimpo = preg_replace('/\D/', '', $request->input('cpf_funcionario'));

        $funcionario = User::where('cpf', $cpfLimpo)->first();

        if (!$funcionario) {
            return back()->with('error', "Nenhum usuário encontrado com este CPF. O funcionário precisa se cadastrar no Clube primeiro.");
        }

        if ($funcionario->id === Auth::id()) {
            return back()->with('warning', "Você é o dono da empresa e já possui permissão total. Não é necessário se adicionar como caixa.");
        }

        // Relacionamento Many-to-Many nativo do Eloquent
        $funcionario->empresasTrabalho()->syncWithoutDetaching([$empresa->id]);

        \App\Models\LogAcao::registrar('CAIXA_ADICIONADO', "Adicionou {$funcionario->complete_name} (CPF: {$funcionario->cpf}) como caixa da empresa {$empresa->nome_empresa}.");

        return redirect()->route('dashboard')->withFragment('minhas-empresas')->with('success', "Servidor(a) {$funcionario->complete_name} autorizado(a) a validar vendas!");
    }

    /**
     * Processa a remoção de um caixa da empresa.
     */
    public function removerCaixa(Request $request)
    {
        $empresaQuery = Empresa::where('id', $request->input('empresa_id'));
        if (!Auth::user()->is_manager) {
            $empresaQuery->where('proprietario_id', Auth::id());
        }
        $empresa = $empresaQuery->firstOrFail();
        $funcionario = User::findOrFail($request->input('funcionario_id'));

        // Método detach remove o relacionamento Many-to-Many
        $funcionario->empresasTrabalho()->detach($empresa->id);

        \App\Models\LogAcao::registrar('CAIXA_REMOVIDO', "Removeu {$funcionario->complete_name} (CPF: {$funcionario->cpf}) dos caixas da empresa {$empresa->nome_empresa}.");

        return redirect()->route('dashboard')->withFragment('minhas-empresas')->with('success', "Permissão de caixa removida de {$funcionario->complete_name}.");
    }

    /**
     * Retorna a lista de caixas vinculados a uma empresa.
     */
    public function listarCaixas($id)
    {
        $empresaQuery = Empresa::where('id', $id);
        if (!Auth::user()->is_manager) {
            $empresaQuery->where('proprietario_id', Auth::id());
        }
        $empresa = $empresaQuery->firstOrFail();
        $caixas = $empresa->funcionariosCaixa()->get(['users.id', 'users.complete_name', 'users.cpf']);
        return response()->json($caixas);
    }
}