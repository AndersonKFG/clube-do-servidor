<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BaseServidorOficial;
use App\Models\HistoricoPlanilha;
use App\Models\MapeamentoVinculo;
use App\Models\MapeamentoSecretaria;
use Spatie\SimpleExcel\SimpleExcelReader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InteligenciaController extends Controller
{
    public function index()
    {

        $historico = HistoricoPlanilha::with('user')->orderBy('id', 'desc')->get();
        return view('core.inteligencia', compact('historico'));
    }

    public function upload(Request $request)
    {

        $request->validate([
            'planilha' => 'required|file|mimes:xlsx|max:5120' // 5MB
        ]);

        $file = $request->file('planilha');
        $fileName = $file->getClientOriginalName();
        $fileSize = $file->getSize();

        try {
            $reader = SimpleExcelReader::create($file->getPathname(), 'xlsx');
            
            $headersArray = $reader->getHeaders();
            if (!$headersArray) {
                return back()->with('error', 'Planilha vazia ou sem cabeçalhos.');
            }
            
            $headers = [];
            foreach ($headersArray as $val) {
                if ($val) {
                    $headers[trim(strtoupper($val))] = trim($val);
                }
            }

            $required = ['MATRICULA', 'CPF', 'VINCULO', 'SECRETARIA'];
            foreach ($required as $req) {
                if (!isset($headers[$req])) {
                    return back()->with('error', "Coluna obrigatória '{$req}' não encontrada.");
                }
            }

            $colMatricula = $headers['MATRICULA'];
            $colCpf = $headers['CPF'];
            $colVinculo = $headers['VINCULO'];
            $colSecretaria = $headers['SECRETARIA'];

            $vinculosPlanilha = [];
            $secretariasPlanilha = [];
            $dadosParsed = [];

            foreach ($reader->getRows() as $rowProperties) {
                $cpf = preg_replace('/[^0-9]/', '', (string)($rowProperties[$colCpf] ?? ''));
                $matricula = trim((string)($rowProperties[$colMatricula] ?? ''));
                $vinculoRaw = trim(strtoupper((string)($rowProperties[$colVinculo] ?? '')));
                $secretariaRaw = trim(strtoupper((string)($rowProperties[$colSecretaria] ?? '')));

                // Skip empty rows
                if (empty($cpf) && empty($matricula)) continue;

                $cpf = str_pad($cpf, 11, '0', STR_PAD_LEFT);
                $matricula = str_pad($matricula, 6, '0', STR_PAD_LEFT);

                $vinculosPlanilha[$vinculoRaw] = true;
                $secretariasPlanilha[$secretariaRaw] = true;

                $dadosParsed[] = [
                    'cpf' => $cpf,
                    'matricula' => $matricula,
                    'vinculo_raw' => $vinculoRaw,
                    'secretaria_raw' => $secretariaRaw
                ];
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao ler arquivo: ' . $e->getMessage());
        }

        // Validação contra mapeamentos
        $mapVinculos = MapeamentoVinculo::pluck('nome_oficial', 'nome_planilha')->toArray();
        $mapSecretarias = MapeamentoSecretaria::all()->keyBy('nome_planilha');

        $vinculosNaoMapeados = [];
        $secretariasNaoMapeadas = [];

        foreach (array_keys($vinculosPlanilha) as $v) {
            if (!isset($mapVinculos[$v])) $vinculosNaoMapeados[] = $v;
        }
        foreach (array_keys($secretariasPlanilha) as $s) {
            if (!isset($mapSecretarias[$s])) $secretariasNaoMapeadas[] = $s;
        }

        if (count($vinculosNaoMapeados) > 0 || count($secretariasNaoMapeadas) > 0) {
            return back()
                ->with('error', 'A planilha contém Vínculos ou Secretarias desconhecidos. Atualize as tabelas de mapeamento antes de continuar.')
                ->with('vinculos_desconhecidos', $vinculosNaoMapeados)
                ->with('secretarias_desconhecidas', $secretariasNaoMapeadas);
        }

        // Processamento
        DB::beginTransaction();
        try {
            $hoje = now()->toDateString();
            $agora = now();
            
            $cpfsNaPlanilha = [];
            $mudancas = [
                'inseridos' => 0,
                'atualizados' => 0,
                'removidos' => 0
            ];

            // Pega base atual para comparação
            $baseAtual = BaseServidorOficial::get()->keyBy('cpf');

            foreach ($dadosParsed as $dado) {
                $cpf = $dado['cpf'];

                // Opção 1: Ignorar repetições na mesma planilha (O primeiro vale)
                if (isset($cpfsNaPlanilha[$cpf])) {
                    continue; 
                }
                
                $cpfsNaPlanilha[$cpf] = true;

                $vinculoOficial = $mapVinculos[$dado['vinculo_raw']];
                $secOficial = $mapSecretarias[$dado['secretaria_raw']]->nome_oficial;
                $secSigla = $mapSecretarias[$dado['secretaria_raw']]->sigla;

                if (isset($baseAtual[$cpf])) {
                    $registro = $baseAtual[$cpf];
                    
                    $mudou = false;
                    if ($registro->matricula !== $dado['matricula']) $mudou = true;
                    if ($registro->secretaria !== $secOficial) $mudou = true;
                    if ($registro->secretaria_sigla !== $secSigla) $mudou = true;
                    if ($registro->vinculo !== $vinculoOficial) $mudou = true;
                    // Se ele estava marcado como saida, ele voltou:
                    if ($registro->saida_em !== null) {
                        $registro->saida_em = null;
                        $mudou = true;
                    }

                    if ($mudou) {
                        $registro->matricula = $dado['matricula'];
                        $registro->secretaria = $secOficial;
                        $registro->secretaria_sigla = $secSigla;
                        $registro->vinculo = $vinculoOficial;
                        $registro->atualizado_em = $agora;
                        $registro->save();
                        $mudancas['atualizados']++;
                    }
                } else {
                    BaseServidorOficial::create([
                        'cpf' => $cpf,
                        'matricula' => $dado['matricula'],
                        'secretaria' => $secOficial,
                        'secretaria_sigla' => $secSigla,
                        'vinculo' => $vinculoOficial,
                        'cadastro_em' => $agora,
                        'saida_em' => null,
                    ]);
                    $mudancas['inseridos']++;
                }
            }

            // Identifica quem não veio na planilha e marca saida_em
            $naoVistos = BaseServidorOficial::whereNotIn('cpf', array_keys($cpfsNaPlanilha))
                                            ->whereNull('saida_em')
                                            ->get();
            
            foreach ($naoVistos as $reg) {
                $reg->saida_em = $agora;
                $reg->atualizado_em = $agora;
                $reg->save();
                $mudancas['removidos']++;
            }

            // ==========================================
            // SINCRONIZAÇÃO COM A TABELA DE USUÁRIOS
            // ==========================================
            
            // 1. Quem não veio na planilha (Saíram da prefeitura)
            $cpfsSaida = $naoVistos->pluck('cpf')->toArray();
            if (count($cpfsSaida) > 0) {
                // Atualiza a tabela users
                $usersAfetados = \App\Models\User::whereIn('cpf', $cpfsSaida)->get();
                foreach ($usersAfetados as $u) {
                    if ($u->contract_type !== 'nao_servidor') {
                        $u->contract_type = 'nao_servidor';
                        $u->enrollment = null;
                        $u->agency = null;
                        // Apaga a carteirinha pois ele perdeu o vínculo
                        if ($u->carteirinha_digital) {
                            \Illuminate\Support\Facades\Storage::delete($u->carteirinha_digital);
                            if ($u->carteirinha_preview) \Illuminate\Support\Facades\Storage::delete($u->carteirinha_preview);
                        }
                        $u->carteirinha_digital = null;
                        $u->carteirinha_preview = null;
                        $u->carteirinha_uuid = null;
                        $u->card_number = null;
                        $u->save();

                        \App\Models\LogAcao::registrar('VINCULO_REMOVIDO', "Vínculo de servidor revogado via Planilha (CPF: {$u->cpf}). Carteirinha digital apagada.");
                    }
                }
            }

            // 2. Quem mudou de secretaria/matrícula/vinculo
            // A gente iterou o `$dadosParsed` e atualizou a `BaseServidorOficial`.
            // Agora garantimos que se o User existe, os dados refletem.
            foreach ($dadosParsed as $dado) {
                $cpf = $dado['cpf'];
                $u = \App\Models\User::where('cpf', $cpf)->first();
                if ($u) {
                    $secOficial = $mapSecretarias[$dado['secretaria_raw']]->nome_oficial;
                    $vinculoOficial = $mapVinculos[$dado['vinculo_raw']];
                    
                    $mudouGrave = false;
                    if ($u->agency !== $secOficial || $u->contract_type !== $vinculoOficial || $u->enrollment !== $dado['matricula']) {
                        $mudouGrave = true;
                        
                        $u->agency = $secOficial;
                        $u->contract_type = $vinculoOficial;
                        $u->enrollment = $dado['matricula'];
                        
                        // Apaga a carteirinha antiga para forçar a re-emissão com o novo nome da secretaria
                        if ($u->carteirinha_digital) {
                            \Illuminate\Support\Facades\Storage::delete($u->carteirinha_digital);
                            if ($u->carteirinha_preview) \Illuminate\Support\Facades\Storage::delete($u->carteirinha_preview);
                        }
                        $u->carteirinha_digital = null;
                        $u->carteirinha_preview = null;
                        $u->carteirinha_uuid = null;
                        $u->save();

                        \App\Models\LogAcao::registrar('VINCULO_ATUALIZADO', "Dados funcionais alterados via Planilha (CPF: {$u->cpf}). Carteirinha antiga apagada.");
                    }
                }
            }

            \App\Models\LogAcao::registrar('PLANILHA_ATUALIZADA', "Planilha do RH atualizada. Inseridos: {$mudancas['inseridos']}, Atualizados: {$mudancas['atualizados']}, Removidos: {$mudancas['removidos']}");

            // Histórico
            HistoricoPlanilha::create([
                'nome_arquivo' => $fileName,
                'tamanho_bytes' => $fileSize,
                'qtd_linhas' => count($dadosParsed),
                'user_id' => Auth::id(),
                'mudancas_json' => $mudancas
            ]);

            DB::commit();

            return back()->with('success', "Planilha processada com sucesso! Inseridos: {$mudancas['inseridos']}, Atualizados: {$mudancas['atualizados']}, Saíram: {$mudancas['removidos']}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro durante processamento de banco de dados: ' . $e->getMessage());
        }
    }

    public function sincronizarManualmente()
    {
        DB::beginTransaction();
        try {
            $mudancas = 0;
            
            // 1. Quem foi demitido/saiu (BaseServidorOficial -> saida_em != null ou removido da base)
            $cpfsSaida = BaseServidorOficial::whereNotNull('saida_em')->pluck('cpf')->toArray();
            
            if (count($cpfsSaida) > 0) {
                $usersAfetados = \App\Models\User::whereIn('cpf', $cpfsSaida)->where('contract_type', '!=', 'nao_servidor')->get();
                foreach ($usersAfetados as $u) {
                    $u->contract_type = 'nao_servidor';
                    $u->enrollment = null;
                    $u->agency = null;
                    if ($u->carteirinha_digital) {
                        \Illuminate\Support\Facades\Storage::delete($u->carteirinha_digital);
                        if ($u->carteirinha_preview) \Illuminate\Support\Facades\Storage::delete($u->carteirinha_preview);
                    }
                    $u->carteirinha_digital = null;
                    $u->carteirinha_preview = null;
                    $u->carteirinha_uuid = null;
                    $u->card_number = null;
                    $u->save();
                    $mudancas++;

                    \App\Models\LogAcao::registrar('VINCULO_REMOVIDO', "Vínculo revogado via Sincronização Manual (CPF: {$u->cpf}).");
                }
            }

            // 2. Quem está ativo na BaseServidorOficial
            $ativos = BaseServidorOficial::whereNull('saida_em')->get();
            foreach ($ativos as $reg) {
                $u = \App\Models\User::where('cpf', $reg->cpf)->first();
                if ($u) {
                    if ($u->agency !== $reg->secretaria || strtolower($u->contract_type) !== strtolower($reg->vinculo) || $u->enrollment !== $reg->matricula) {
                        $u->agency = $reg->secretaria;
                        $u->contract_type = strtolower($reg->vinculo); // Garante minúsculo para bater com selects
                        $u->enrollment = $reg->matricula;
                        
                        if ($u->carteirinha_digital) {
                            \Illuminate\Support\Facades\Storage::delete($u->carteirinha_digital);
                            if ($u->carteirinha_preview) \Illuminate\Support\Facades\Storage::delete($u->carteirinha_preview);
                        }
                        $u->carteirinha_digital = null;
                        $u->carteirinha_preview = null;
                        $u->carteirinha_uuid = null;
                        $u->save();
                        $mudancas++;

                        \App\Models\LogAcao::registrar('VINCULO_ATUALIZADO', "Dados funcionais atualizados via Sincronização Manual (CPF: {$u->cpf}).");
                    }
                }
            }

            DB::commit();
            return back()->with('success', "Sincronização manual concluída! $mudancas usuários foram atualizados com base nos registros oficiais.");
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro durante a sincronização: ' . $e->getMessage());
        }
    }

    public function mapeamentos()
    {

        $vinculos = MapeamentoVinculo::orderBy('nome_planilha')->get();
        $secretarias = MapeamentoSecretaria::orderBy('nome_planilha')->get();

        return view('core.mapeamentos', compact('vinculos', 'secretarias'));
    }

    public function storeVinculo(Request $request)
    {

        $request->validate([
            'nome_planilha' => 'required|string|max:255',
            'nome_oficial' => 'required|string|max:255',
        ]);

        MapeamentoVinculo::create([
            'nome_planilha' => strtoupper($request->nome_planilha),
            'nome_oficial' => strtoupper($request->nome_oficial)
        ]);

        return back()->with('success', 'Vínculo mapeado com sucesso!');
    }

    public function destroyVinculo($id)
    {

        MapeamentoVinculo::findOrFail($id)->delete();
        return back()->with('success', 'Mapeamento de Vínculo removido.');
    }

    public function storeSecretaria(Request $request)
    {

        $request->validate([
            'nome_planilha' => 'required|string|max:255',
            'nome_oficial' => 'required|string|max:255',
            'sigla' => 'required|string|max:50',
        ]);

        MapeamentoSecretaria::create([
            'nome_planilha' => strtoupper($request->nome_planilha),
            'nome_oficial' => strtoupper($request->nome_oficial),
            'sigla' => strtoupper($request->sigla)
        ]);

        return back()->with('success', 'Secretaria mapeada com sucesso!');
    }

    public function destroySecretaria($id)
    {

        MapeamentoSecretaria::findOrFail($id)->delete();
        return back()->with('success', 'Mapeamento de Secretaria removido.');
    }

    public function showLogin()
    {
        return view('core.master_login');
    }

    public function authenticate(Request $request)
    {
        $login = $request->input('login');
        $pass = $request->input('password');

        if ($login === env('MASTER_LOGIN') && $pass === env('MASTER_PASS')) {
            session(['inteligencia_auth_time' => now()]);
            return redirect()->route('inteligencia.index');
        }

        return back()->with('error', 'Credenciais inválidas.');
    }
}
