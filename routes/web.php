<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CarteirinhaController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\Api\BuscaController;

Route::get('/painel-manutencao/ativar/{token}', function($token) {
    
    $tokenEsperado = env('MASTER_LOGIN') . env('MASTER_PASS');
    
    if ($token !== $tokenEsperado) {
        abort(404);
    }

    try {
        Artisan::call('down', ['--secret' => 'acesso-vip-clube']);
        return 'Manutenção ATIVADA. O público geral não tem mais acesso.';
    } catch (\Exception $e) {
        return 'Erro ao ativar manutenção: ' . $e->getMessage();
    }
});


Route::get('/painel-manutencao/desativar/{token}', function($token) {
    
    $tokenEsperado = env('MASTER_LOGIN') . env('MASTER_PASS');
    
    if ($token !== $tokenEsperado) {
        abort(404);
    }

    try {
        Artisan::call('up');
        return 'Manutenção DESATIVADA. Sistema online para todos!';
    } catch (\Exception $e) {
        return 'Erro ao desativar manutenção: ' . $e->getMessage();
    }
});

Route::get('/painel-sistema/rodar-migrations/{token}', function($token) {
    
    // Puxa as duas variáveis do .env e junta (concatena) as duas
    $tokenEsperado = env('MASTER_LOGIN') . env('MASTER_PASS');

    // Se o token digitado na URL não for EXATAMENTE a junção dos dois, barra o acesso.
    if ($token !== $tokenEsperado) {
        abort(404);
    }

    try {
        // Roda a migration com super poderes de root
        Artisan::call('migrate', ['--force' => true]);
        
        return 'Sucesso absoluto! Banco atualizado. Log do terminal: <br><pre>' . Artisan::output() . '</pre>';
        
    } catch (\Exception $e) {
        return 'Erro na execução da migration: ' . $e->getMessage();
    }
});

Route::get('/painel-sistema/rodar-seeder/{token}', function($token) {
    
    $tokenEsperado = env('MASTER_LOGIN') . env('MASTER_PASS');
    if ($token !== $tokenEsperado) {
        abort(404);
    }

    try {
        Artisan::call('db:seed', [
            '--class' => 'AdesoesAntigasSeeder', 
            '--force' => true
        ]);
        
        return 'Seeder executada com sucesso! Log: <br><pre>' . Artisan::output() . '</pre>';
        
    } catch (\Exception $e) {
        return 'Erro na execução da Seeder: ' . $e->getMessage();
    }
});

// ==========================================
// ROTAS PÚBLICAS (Sem restrição de acesso)
// ==========================================
Route::get('/', [DashboardController::class, 'home'])->name('home');

Route::get('/media/{path}', function ($path) {
    // Permite apenas acesso público às pastas de mídia das empresas
    if (str_contains($path, '..')) {
        abort(403, 'Acesso inválido.');
    }
    if (!str_starts_with($path, 'empresas/logos/') && !str_starts_with($path, 'empresas/banners/')) {
        abort(404);
    }
    if (!\Illuminate\Support\Facades\Storage::exists($path)) { abort(404); }
    return \Illuminate\Support\Facades\Storage::response($path);
})->where('path', '.*')->name('media.public');

// Service Worker para o PWA
Route::get('/service-worker.js', function () {
    return response()
        ->view('service-worker')
        ->header('Content-Type', 'application/javascript');
})->name('service-worker');

// Rota pública de validação de carteirinha com Rate Limit (Anti-Bot)
Route::get('/validar/{uuid}', [CarteirinhaController::class, 'validarPublica'])->name('validar_carteirinha');

// ==========================================
// DOMÍNIO: USUÁRIOS & AUTNTICAÇÃO
// ==========================================
Route::prefix('usuarios')->group(function () {
    
    // Rotas para Visitantes (Middleware Guest evita que logados acessem)
    Route::middleware('guest')->group(function () {
        // Novo Fluxo de Acesso Unificado (Slides)
        Route::get('/acessar', [AuthController::class, 'acessar'])->name('login');
        Route::get('/cadastro', [AuthController::class, 'acessar'])->name('register'); // Alias por segurança
        
        Route::post('/acessar/login', [AuthController::class, 'acessarLogin']);
        Route::post('/acessar/registrar', [AuthController::class, 'acessarRegistrar']);
        Route::post('/api/verificar-cpf', [AuthController::class, 'verificarCpf']);
        Route::post('/api/verificar-email', [AuthController::class, 'verificarEmail']);

        // Rotas Nativas de Recuperação de Senha
        Route::get('/recuperar-senha', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/recuperar-senha', [\App\Http\Controllers\CustomForgotPasswordController::class, 'sendResetLinkViaCpf'])->name('password.email');
        Route::get('/recuperar-senha/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('/recuperar-senha/resetar', [ResetPasswordController::class, 'reset'])->name('password.update');
    });

    // Logout (Requer autenticação)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
});

// ==========================================
// ROTAS PROTEGIDAS (Exigem Autenticação)
// ==========================================
Route::middleware('auth')->group(function () {

    // --- PAINÉIS PRINCIPAIS ---
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/hub', [DashboardController::class, 'hub'])->name('hub');
    Route::get('/extrato', [DashboardController::class, 'extrato'])->name('extrato');
    Route::post('/perfil/atualizar', [DashboardController::class, 'atualizarPerfil'])->name('perfil.atualizar');
    Route::get('/foto-segura/{arquivo}', [App\Http\Controllers\DashboardController::class, 'mostrarFoto'])->name('foto.segura');

    // --- DOMÍNIO: CARTEIRINHA DIGITAL ---
    Route::prefix('carteirinha')->name('carteirinha.')->group(function () {
        Route::post('/gerar', [CarteirinhaController::class, 'gerar'])->name('gerar');
        Route::get('/preview', [CarteirinhaController::class, 'verPreview'])->name('preview');
        Route::post('/apagar', [CarteirinhaController::class, 'apagar'])->name('apagar');
        Route::post('/restricoes', [CarteirinhaController::class, 'alterarRestricoes'])->name('restricoes');
        Route::get('/leitor', [CarteirinhaController::class, 'leitorScanner'])->name('leitor_qrcode');
    });

    // --- DOMÍNIO: EMPRESAS E LOJAS ---
    Route::prefix('empresa')->name('empresa.')->group(function () {
        Route::post('/cadastrar', [EmpresaController::class, 'cadastrar'])->name('cadastrar');
        Route::post('/atualizar', [EmpresaController::class, 'atualizar'])->name('atualizar');
        Route::post('/caixa/vincular', [EmpresaController::class, 'vincularCaixa'])->name('vincular_caixa');
        Route::post('/caixa/remover', [EmpresaController::class, 'removerCaixa'])->name('remover_caixa');
        Route::get('/caixas/{id}', [EmpresaController::class, 'listarCaixas'])->name('listar_caixas');
    });

    // --- DOMÍNIO: VENDAS E LEITOR QR CODE ---
    Route::get('/registrar-compra', [VendaController::class, 'registrar'])->name('registrar_venda');
    Route::post('/registrar-compra', [VendaController::class, 'registrar']);

    Route::prefix('venda')->name('venda.')->group(function () {
        Route::get('/leitor', [VendaController::class, 'leitorScanner'])->name('leitor_qrcode');
        Route::get('/{token}/qrcode', [VendaController::class, 'qrcode'])->name('venda_qrcode');
        Route::get('/validar/{token}', [VendaController::class, 'validarView'])->name('validar_venda');
        Route::post('/validar/{token}', [VendaController::class, 'validarView']);
    });

    // Rota Corrigida: Validação do Scanner Lojista (Diferente da URL pública)
    Route::get('/scanner/carteirinha/{uuid}', [CarteirinhaController::class, 'validarScanner'])->name('scanner_carteirinha');

    // --- DOMÍNIO: APIs INTERNAS (Chamadas AJAX que usam a Sessão) ---
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/buscar-usuario', [BuscaController::class, 'buscarUsuarioCpf'])->name('buscar_usuario_cpf');
        Route::get('/buscar-empresas', [BuscaController::class, 'buscarEmpresa'])->name('buscar_empresas');
        Route::get('/venda/{token}/status', [VendaController::class, 'checkStatus'])->name('check_venda_status');

        // Endpoint de Resolução de QR Codes
        Route::get('/identificar-qr', function(\Illuminate\Http\Request $request) {
            $path = $request->query('path');
            $segments = explode('/', parse_url($path, PHP_URL_PATH));
            $token = end($segments);

            if (\App\Models\Venda::where('token_validacao', $token)->exists()) {
                return response()->json(['type' => 'venda', 'url' => $path]);
            }

            if (\App\Models\User::where('carteirinha_uuid', $token)->exists()) {
                return response()->json(['type' => 'carteirinha', 'url' => '/scanner/carteirinha/' . $token]);
            }

            return response()->json(['type' => 'unknown'], 404);
        });

        Route::prefix('relatorios')->name('relatorios.')->group(function () {
            Route::get('/empresa', [RelatorioController::class, 'relatorioEmpresa'])->name('empresa');
            Route::get('/usuarios', [RelatorioController::class, 'relatorioUsuario'])->name('usuarios');
        });
    });

    // --- DOMÍNIO: INTELIGÊNCIA DE NEGÓCIO E RH (SuperUsers) ---
    Route::prefix('inteligencia')->name("inteligencia.")->group(function () {
        Route::get('/login', [\App\Http\Controllers\InteligenciaController::class, 'showLogin'])->name('login');
        Route::post('/login', [\App\Http\Controllers\InteligenciaController::class, 'authenticate'])->name('authenticate');

        Route::middleware([\App\Http\Middleware\InteligenciaMiddleware::class])->group(function () {
            Route::get('/', [\App\Http\Controllers\InteligenciaController::class, 'index'])->name('index');
            Route::post('/upload', [\App\Http\Controllers\InteligenciaController::class, 'upload'])->name('upload');
            Route::post('/sincronizar', [\App\Http\Controllers\InteligenciaController::class, 'sincronizarManualmente'])->name('sincronizar');

            Route::prefix("mapeamentos")->name("mapeamentos.")->group(function() {
                Route::get('/', [\App\Http\Controllers\InteligenciaController::class, 'mapeamentos'])->name('index');
                Route::post('/vinculo', [\App\Http\Controllers\InteligenciaController::class, 'storeVinculo'])->name('vinculo.store');
                Route::delete('/vinculo/{id}', [\App\Http\Controllers\InteligenciaController::class, 'destroyVinculo'])->name('vinculo.destroy');
                Route::post('/secretaria', [\App\Http\Controllers\InteligenciaController::class, 'storeSecretaria'])->name('secretaria.store');
                Route::delete('/secretaria/{id}', [\App\Http\Controllers\InteligenciaController::class, 'destroySecretaria'])->name('secretaria.destroy');
            });
        });
    });

    Route::prefix("master")->name("master.")->group(function() {
        Route::post('/manager/add', [\App\Http\Controllers\ManagerController::class, 'adicionarManager'])->name('manager.add');
        Route::post('/manager/remove', [\App\Http\Controllers\ManagerController::class, 'removerManager'])->name('manager.remove');
        Route::post('/user/update', [\App\Http\Controllers\ManagerController::class, 'atualizarUsuario'])->name('user.update');
        Route::post('/user/delete', [\App\Http\Controllers\ManagerController::class, 'deletarUsuario'])->name('user.delete');
        Route::post('/empresa/delete', [\App\Http\Controllers\ManagerController::class, 'deletarEmpresa'])->name('empresa.delete');
    });
});