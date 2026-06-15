<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\User;
use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function home()
    {
        $empresas = Empresa::where('ativa', true)->orderByDesc('data_cadastro')->get();
        return view('core.home', compact('empresas'));
    }

    public function hub()
    {
        $user = Auth::user();
        $is_lojista = Empresa::where('proprietario_id', $user->id)->exists() || $user->empresasTrabalho()->exists();
        $is_admin = $user->is_manager;

        // Limpar vendas expiradas e buscar venda pendente
        $venda_pendente = \App\Models\Venda::where('servidor_id', $user->id)
            ->where('status', 'pendente')
            ->first();

        if ($venda_pendente) {
            // Verifica se expirou (mais de 10 minutos)
            $segundosPassados = $venda_pendente->data_registro->diffInSeconds(now());
            if ($segundosPassados > 600) {
                $venda_pendente->update(['status' => 'expirada']);
                $venda_pendente = null; // Não exibe mais
            }
        }

        $is_server = $user->contract_type !== 'nao_servidor' || $user->is_manager;

        return view('core.hub', compact('is_lojista', 'is_admin', 'venda_pendente', 'is_server'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        $is_admin = $user->is_manager;
        $is_server = $user->contract_type !== 'nao_servidor' || $user->is_manager;
        $empresas_dono = $user->empresasDono;
        $is_owner = $empresas_dono->isNotEmpty() || $is_admin;
        $is_caixa = $user->empresasTrabalho()->exists();

        $context = [
            'is_admin' => $is_admin,
            'is_server' => $is_server,
            'is_owner' => $is_owner,
            'is_caixa' => $is_caixa,
            'empresas_dono' => $empresas_dono,
            'secretarias' => DB::table('users')
                ->whereNotNull('agency')
                ->where('agency', '!=', '')
                ->distinct()
                ->orderBy('agency')
                ->pluck('agency'),
        ];

        if ($is_admin) {
            $context['todas_empresas'] = Empresa::orderByDesc('data_cadastro')->get();

            $queryEmpresas = Empresa::orderByDesc('data_cadastro');
            if (request('busca_empresa')) {
                $buscaEmpresa = request('busca_empresa');
                $queryEmpresas->where(function($q) use ($buscaEmpresa) {
                    $q->where('nome_empresa', 'like', "%{$buscaEmpresa}%")
                      ->orWhere('razao_social', 'like', "%{$buscaEmpresa}%")
                      ->orWhere('cnpj', 'like', "%{$buscaEmpresa}%");
                });
            }
            $context['empresas_paginadas'] = $queryEmpresas->paginate(12)->withQueryString();
            
            $queryUsers = DB::table('users')
                ->select(
                    'id', 'complete_name', 'cpf', 'phone', 'email', 'enrollment', 
                    'agency', 'carteirinha_digital', 'carteirinha_preview', 'selfie', 
                    'contract_type', 'pode_emitir_carteirinha', 'carteirinha_bloqueada', 'carteirinha_uuid'
                );

            if (request('busca_usuario')) {
                $buscaUsuario = request('busca_usuario');
                $queryUsers->where(function($q) use ($buscaUsuario) {
                    $q->where('complete_name', 'like', "%{$buscaUsuario}%")
                      ->orWhere('cpf', 'like', "%{$buscaUsuario}%")
                      ->orWhere('enrollment', 'like', "%{$buscaUsuario}%");
                });
            }

            $vinculosNomes = [
                'efetivo' => 'Efetivo',
                'comissionado' => 'Comissionado',
                'contratado' => 'Contratado',
                'estagiario' => 'Estagiário',
                'aposentado' => 'Aposentado/Pensionista',
                'nao_servidor' => 'Não Servidor'
            ];

            $servidores = $queryUsers->orderByDesc('created_at')
                ->get()
                ->map(function ($s) use ($vinculosNomes) {
                $cpf_str = str_pad($s->cpf, 11, '0', STR_PAD_LEFT);
                $cpf_mascarado = substr($cpf_str, 0, 3) . '.***.***-' . substr($cpf_str, 9);
                
                return (object) [
                    'id' => $s->id,
                    'nome' => $s->complete_name ?: "Usuário sem nome",
                    'cpf_mascarado' => $cpf_mascarado,
                    'cpf_real' => $s->cpf,
                    'telefone' => $s->phone ?: "Não Informado",
                    'email' => $s->email ?: "Não Informado",
                    'matricula' => $s->enrollment ?: "Não Informado",
                    'secretaria' => $s->agency ?: "Não Informado",
                    'tem_carteirinha' => !empty($s->carteirinha_uuid),
                    'foto_url' => $s->selfie ? route('foto.segura', ['arquivo' => basename($s->selfie)]) : null,
                    'vinculo_nome' => isset($vinculosNomes[strtolower($s->contract_type)]) ? $vinculosNomes[strtolower($s->contract_type)] : ucfirst($s->contract_type ?: "Não Informado"),
                    'vinculo_valor' => strtolower($s->contract_type),
                    'pode_emitir' => $s->pode_emitir_carteirinha,
                    'carteirinha_bloqueada' => $s->carteirinha_bloqueada,
                    'carteirinha_preview' => $s->carteirinha_preview,
                ];
            });

            // Paginação manual para collection gerada
            $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
            $perPage = 12;
            $currentItems = $servidores->slice(($currentPage - 1) * $perPage, $perPage)->all();
            $context['servidores_seguros'] = new \Illuminate\Pagination\LengthAwarePaginator($currentItems, count($servidores), $perPage, $currentPage, ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => request()->query()]);
        } // Fecha o if ($is_admin)

        if ($user->is_superuser) {
            $context['managers'] = User::where('is_manager', true)->paginate(12);
            $context['logs_acoes'] = \App\Models\LogAcao::with('user')->orderByDesc('created_at')->paginate(50);
        }

        return view('core.dashboard', $context);
    }

    public function extrato()
    {
        $vendas = Venda::where('servidor_id', Auth::id())->orderByDesc('data_registro')->get();
        $vendasAprovadas = $vendas->where('status', 'aprovada');

        $teria_gasto = $vendasAprovadas->sum('valor_total');
        
        // Calcular via Collection para evitar erros do SQLite com DB::raw dentro do sum()
        $economia_total = $vendasAprovadas->sum(function($v) {
            return $v->valor_total - $v->valor_pago;
        });

        return view('core.extrato', compact('vendas', 'teria_gasto', 'economia_total'));
    }

    public function atualizarPerfil(Request $request)
    {
        $targetUserId = $request->input('user_id');
        $isAdmin = Auth::user()->is_manager;

        if ($targetUserId && $isAdmin) {
            $userToUpdate = User::findOrFail($targetUserId);
        } else {
            $userToUpdate = Auth::user();
        }

        if ($userToUpdate->id !== Auth::id() && !$isAdmin) {
            return back()->with('error', 'Acesso Negado: Você não tem permissão para alterar o perfil de outro usuário.');
        }

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $userToUpdate->id,
            'phone' => 'nullable|string|max:15',
            'complete_name' => 'required|string|max:255',
        ]);

        $userToUpdate->complete_name = $request->input('complete_name');
        $userToUpdate->email = $request->input('email');
        
        // Garante que o telefone contenha apenas números antes de chegar ao Controller
        $telefoneLimpo = $request->input('phone') ? preg_replace('/\D/', '', $request->input('phone')) : null;
        $userToUpdate->phone = $telefoneLimpo;

        if ($request->hasFile('selfie')) {
            $caminho = \App\Services\UploadPathService::caminhoSelfieServidor($userToUpdate->cpf, $request->file('selfie')->getClientOriginalName());
            
            // Separa a pasta ("servidores/selfies") do nome do arquivo ("123.jpg")
            $request->file('selfie')->storeAs(dirname($caminho), basename($caminho));
            
            $userToUpdate->selfie = $caminho;
        }

        $mudancas = [];
        foreach ($userToUpdate->getDirty() as $campo => $novoValor) {
            if ($campo === 'selfie') {
                $mudancas[] = "Atualizou foto/selfie";
            } else {
                $valorAntigo = $userToUpdate->getOriginal($campo);
                $mudancas[] = "$campo de '$valorAntigo' para '$novoValor'";
            }
        }
        $textoMudancas = count($mudancas) > 0 ? " Alterações: " . implode('; ', $mudancas) : " (Nenhuma alteração real).";

        $userToUpdate->save();

        \App\Models\LogAcao::registrar('PERFIL_ATUALIZADO', "Perfil do usuário {$userToUpdate->complete_name} atualizado." . $textoMudancas);

        return redirect()->route('dashboard')->withFragment('perfil')->with('success', 'Perfil atualizado com sucesso!');
    }

    public function mostrarFoto($arquivo)
    {
        $nomeArquivo = basename($arquivo);
        
        // Verifica as duas pastas privadas onde os arquivos sensíveis são guardados
        $caminhosTentativas = [
            'servidores/selfies/' . $nomeArquivo,
            'servidores/carteirinhas/' . $nomeArquivo
        ];

        foreach ($caminhosTentativas as $caminho) {
            if (\Illuminate\Support\Facades\Storage::exists($caminho)) {
                return \Illuminate\Support\Facades\Storage::response($caminho);
            }
        }

        abort(404); // Se não achar em nenhum dos dois, retorna erro 404
    }
}