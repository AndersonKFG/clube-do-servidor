<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\User;
use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    public function relatorioEmpresa(Request $request)
    {
        $empresaId = $request->input('empresa_id', 'todas');
        $user = Auth::user();

        if ($user->is_manager) {
            $queryEmpresas = Empresa::query();
        } else {
            $queryEmpresas = Empresa::where('proprietario_id', $user->id);
        }

        if ($empresaId !== 'todas') {
            $queryEmpresas->where('id', $empresaId);
        }

        $empresasPermitidas = $queryEmpresas->pluck('id')->toArray();

        if (empty($empresasPermitidas)) {
            return response()->json(['erro' => 'Acesso negado.'], 403);
        }

        // Query Base
        $vendasAprovadas = Venda::whereIn('empresa_id', $empresasPermitidas)->where('status', 'aprovada');

        if ($request->filled('data_inicio')) {
            $vendasAprovadas->whereDate('data_registro', '>=', $request->data_inicio);
        }
        if ($request->filled('data_fim')) {
            $vendasAprovadas->whereDate('data_registro', '<=', $request->data_fim);
        }
        if ($request->filled('caixa_id') && $request->caixa_id !== 'todos') {
            $vendasAprovadas->where('validado_por_id', $request->caixa_id);
        }

        $volVend = (clone $vendasAprovadas)->sum('valor_pago');
        $qtdVendas = (clone $vendasAprovadas)->count();

        // Agrupamento por Data
        $agrupamentoDias = (clone $vendasAprovadas)
            ->selectRaw('DATE(data_registro) as data')
            ->selectRaw('SUM(valor_pago) as faturamento')
            ->selectRaw('SUM(valor_total - valor_pago) as desconto')
            ->groupBy('data')
            ->orderBy('data')
            ->get();

        // Agrupamento por Caixas
        $agrupamentoCaixas = (clone $vendasAprovadas)
            ->join('users', 'vendas.validado_por_id', '=', 'users.id')
            ->select('users.complete_name as nome', DB::raw('count(*) as total'))
            ->groupBy('users.id', 'users.complete_name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Opções de Caixas (Filtro)
        $caixasOpcoes = DB::table('empresa_user')
            ->join('users', 'empresa_user.user_id', '=', 'users.id')
            ->whereIn('empresa_user.empresa_id', $empresasPermitidas)
            ->select('users.id', 'users.complete_name as nome')
            ->distinct()
            ->get();

        // Agrupamento por Empresa (Top Empresas)
        $agrupamentoEmpresas = clone $vendasAprovadas;
        $agrupamentoEmpresas = $agrupamentoEmpresas
            ->join('empresas', 'vendas.empresa_id', '=', 'empresas.id')
            ->select('empresas.nome_empresa as nome', DB::raw('sum(vendas.valor_pago) as faturamento'))
            ->groupBy('empresas.id', 'empresas.nome_empresa')
            ->orderByDesc('faturamento')
            ->limit(10)
            ->get();

        return response()->json([
            'kpis' => [
                'vol_original' => (float) (clone $vendasAprovadas)->sum('valor_total'),
                'vol_vendido' => (float) $volVend,
                'desc_concedidos' => (float) (clone $vendasAprovadas)->sum(DB::raw('valor_total - valor_pago')),
                'ticket_medio' => $qtdVendas > 0 ? (float) ($volVend / $qtdVendas) : 0,
                'qtd_vendas' => $qtdVendas
            ],
            'grafico_faturamento' => [
                'labels' => $agrupamentoDias->pluck('data')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m')),
                'faturamento' => $agrupamentoDias->pluck('faturamento'),
                'descontos' => $agrupamentoDias->pluck('desconto')
            ],
            'grafico_caixas' => [
                'labels' => $agrupamentoCaixas->pluck('nome'),
                'dados' => $agrupamentoCaixas->pluck('total')
            ],
            'grafico_top_empresas' => [
                'labels' => $agrupamentoEmpresas->pluck('nome'),
                'dados' => $agrupamentoEmpresas->pluck('faturamento')
            ],
            'caixas_opcoes' => $caixasOpcoes
        ]);
    }

    public function relatorioUsuario(Request $request)
    {
        $user = Auth::user();

        if (!$user->is_manager) {
            return response()->json(['erro' => 'Acesso negado.'], 403);
        }

        $secretaria = $request->input('secretaria', 'todos');
        $vinculo = $request->input('vinculo', 'todos');
        $buscaServidor = trim($request->input('busca_servidor', ''));

        // Querysets base
        $servidores = User::where('contract_type', '!=', 'nao_servidor');
        $vendas = Venda::where('status', 'aprovada')
            ->join('users', 'vendas.servidor_id', '=', 'users.id'); // Join necessário para filtrar vendas pelos dados do servidor

        // Filtros Dinâmicos
        if ($secretaria !== 'todos') {
            $servidores->where('agency', $secretaria);
            $vendas->where('users.agency', $secretaria);
        }

        if ($vinculo !== 'todos') {
            $servidores->where('contract_type', $vinculo);
            $vendas->where('users.contract_type', $vinculo);
        }

        if (!empty($buscaServidor)) {
            $servidores->where(function ($q) use ($buscaServidor) {
                $q->where('complete_name', 'like', "%{$buscaServidor}%")
                  ->orWhere('cpf', 'like', "%{$buscaServidor}%");
            });

            $vendas->where(function ($q) use ($buscaServidor) {
                $q->where('users.complete_name', 'like', "%{$buscaServidor}%")
                  ->orWhere('users.cpf', 'like', "%{$buscaServidor}%");
            });
        }

        if ($request->filled('data_inicio')) {
            $vendas->whereDate('vendas.data_registro', '>=', $request->data_inicio);
        }
        if ($request->filled('data_fim')) {
            $vendas->whereDate('vendas.data_registro', '<=', $request->data_fim);
        }

        // Cálculo dos KPIs
        $totalServidores = (clone $servidores)->count();
        $cartoesEmitidos = (clone $servidores)->whereNotNull('carteirinha_uuid')->count();
        $economiaGerada = (clone $vendas)->sum(\Illuminate\Support\Facades\DB::raw('vendas.valor_total - vendas.valor_pago'));

        // Gráficos (Agrupamentos)
        $rankingSecretarias = (clone $servidores)
            ->whereNotNull('agency')
            ->where('agency', '!=', '')
            ->select('agency', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('agency')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $perfilVinculos = (clone $servidores)
            ->select('contract_type', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('contract_type')
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'kpis' => [
                'total_servidores' => $totalServidores,
                'cartoes_emitidos' => $cartoesEmitidos,
                'economia_gerada' => (float) $economiaGerada,
            ],
            'grafico_secretarias' => [
                'labels' => $rankingSecretarias->pluck('agency'),
                'dados' => $rankingSecretarias->pluck('total'),
            ],
            'grafico_vinculos' => [
                'labels' => $perfilVinculos->pluck('contract_type'), // O Display Name formatado seria resolvido no JS ou via Helper
                'dados' => $perfilVinculos->pluck('total'),
            ]
        ]);
    }
}