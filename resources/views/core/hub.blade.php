
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Hub - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('css/hub.css') }}">
    <link rel="manifest" href="{{ asset('js/manifest.json') }}">
    
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Clube Servidor">

    <style>
        @keyframes slideUp { from { opacity: 0; transform: translate(-50%, 20px); } to { opacity: 1; transform: translate(-50%, 0); } }
        
        /* CSS DO MODAL (Faltava no Hub) */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(17, 24, 39, 0.6); z-index: 2000; justify-content: center;
            align-items: center; backdrop-filter: blur(4px);
        }
        .modal-content {
            background: white; border-radius: 16px; padding: 35px; width: 90%; max-width: 500px;
            position: relative; box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .btn-fechar-modal {
            position: absolute; top: 15px; right: 15px; background: #f3f4f6; border: none;
            width: 35px; height: 35px; border-radius: 50%; font-size: 1.2rem; color: #6b7280;
            cursor: pointer; display: flex; justify-content: center; align-items: center;
        }
    </style>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register("/service-worker.js")
                    .then(reg => console.log('Service Worker registrado!', reg.scope))
                    .catch(err => console.log('Falha ao registrar', err));
            });
        }
        
        // JS DO MODAL (Faltava no Hub)
        function abrirModal(modalId) {
            const modal = document.getElementById(modalId);
            if(modal) { modal.style.display = 'flex'; }
        }
        function fecharModal(modalId) {
            const modal = document.getElementById(modalId);
            if(modal) { modal.style.display = 'none'; }
        }
    </script>
    <style>
        @font-face {
            font-family: 'Space Grotesk Local';
            src: url('{{ asset("fonts/SpaceGrotesk-VariableFont_wght.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        * {
            font-family: 'Space Grotesk Local', sans-serif !important;
        }
    </style>
</head>
<body>

    <header class="hub-navbar">
        <img src="{{ asset('img/logo-clube-cch.png') }}" alt="Clube do Servidor" class="hub-logo">
        <div class="user-nav-area">
            <div class="hub-saudacao" title="{{ Auth::user()->complete_name }}">Olá, {{ Auth::user()->complete_name }}</div>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; padding: 0; color: inherit; cursor: pointer; display: flex; align-items: center;" title="Sair">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #ef4444;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                </button>
            </form>
        </div>
    </header>

    <main class="hub-container">
        @if($errors->any())
            @foreach($errors->all() as $error)
                <div class="alert-error">{{ $error }}</div>
            @endforeach
        @endif
        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(isset($venda_pendente) && $venda_pendente)
            <a href="{{ route('venda.venda_qrcode', ['token' => $venda_pendente->token_validacao]) }}" style="display: block; background-color: #fef3c7; color: #92400e; border: 1px solid #f59e0b; padding: 15px; border-radius: 12px; margin-bottom: 20px; text-decoration: none; text-align: center; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.2s;" onmouseover="this.style.backgroundColor='#fde68a'" onmouseout="this.style.backgroundColor='#fef3c7'">
                ⏳ Você tem um QR Code de compra pendente. <br>
                <span style="text-decoration: underline;">Clique aqui para exibi-lo novamente ao lojista.</span>
            </a>
        @endif

        <!-- Botão: Minha Carteirinha -->
        @if($is_server)
        <a href="#" onclick="abrirModal('modalMinhaCarteirinha'); return false;" class="action-btn" style="background-color: #3b82f6; color: white;">
            <div class="btn-text">
                <h3>Minha Carteirinha</h3>
                <p>Ver documento digital</p>
            </div>
        </a>
        @endif

        @php
            $tem_carteirinha = !empty(Auth::user()->carteirinha_digital) || !empty(Auth::user()->carteirinha_preview);
        @endphp

        <!-- Botão: Registrar Compra -->
        @if($is_server && $tem_carteirinha)
        <a href="{{ route('registrar_venda') }}" class="action-btn btn-comprar">
            <div class="btn-text">
                <h3>Registrar Compra</h3>
                <p>Gerar QR Code para desconto</p>
            </div>
        </a>
        @endif

        <!-- Botão: Extrato (Novo) -->
        @if($is_server && $tem_carteirinha)
        <a href="{{ route('extrato') }}" class="action-btn" style="background-color: #3b82f6; color: white;">
            <div class="btn-text">
                <h3>Meu Extrato</h3>
                <p>Ver histórico de compras e economia</p>
            </div>
        </a>
        @endif

        <!-- Botão: Validar Venda (Lojista) -->
        @if($is_lojista || $is_admin)
        <a href="{{ route('venda.leitor_qrcode') }}" class="action-btn btn-validar">
            <div class="btn-text">
                <h3>Validar Venda</h3>
                <p>Escanear código do cliente</p>
            </div>
        </a>
        @endif

        <!-- Botão: Scanner de Carteirinha (Novo) -->
        @if($is_lojista || $is_admin)
        <a href="{{ route('carteirinha.leitor_qrcode') }}" class="action-btn" style="background-color: #f59e0b; color: white;">
            <div class="btn-text">
                <h3>Validar Carteirinha</h3>
                <p>Escanear carteirinha de servidor</p>
            </div>
        </a>
        @endif
        
        <a href="{{ route('dashboard') }}" style="display: block; text-align: center; margin-top: 20px; color: #64748b; text-decoration: underline; font-size: 0.9rem; font-weight: 500;">Acessar Painel Completo</a>

        <!-- Redes Sociais no Hub -->
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
            <div style="font-size: 0.8rem; color: #6b7280; margin-bottom: 10px; font-weight: 600; text-transform: uppercase;">Siga o Clube</div>
            <div style="display: flex; justify-content: center; gap: 15px;">
                <a href="https://instagram.com/clubedoservidor" target="_blank" style="color: #64748b; text-decoration: none; font-size: 1.5rem; transition: 0.2s;" onmouseover="this.style.color='#E1306C'" onmouseout="this.style.color='#64748b'">
                    <img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" alt="Instagram" style="width: 24px; height: 24px; filter: grayscale(100%); opacity: 0.7; transition: 0.2s;" onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1'" onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.7'">
                </a>
                <a href="https://wa.me/556599999999" target="_blank" style="color: #64748b; text-decoration: none; font-size: 1.5rem; transition: 0.2s;" onmouseover="this.style.color='#25D366'" onmouseout="this.style.color='#64748b'">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp" style="width: 24px; height: 24px; filter: grayscale(100%); opacity: 0.7; transition: 0.2s;" onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1'" onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.7'">
                </a>
            </div>
        </div>
    </main>

    <!-- Modal de Validação de Carteirinha via Scanner -->
    <div class="modal-overlay" id="modalResultadoValidacao">
        <div class="modal-content" id="conteudoModalValidacao">
            <button class="btn-fechar-modal" onclick="fecharModal('modalResultadoValidacao')">×</button>
            <div id="resultadoValidador"></div>
        </div>
    </div>

    <!-- Banner PWA -->
    <div id="banner-instrucao-app" style="display: none; position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 400px; background: #018333; color: white; padding: 20px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); z-index: 9999; text-align: center;">
        <button onclick="document.getElementById('banner-instrucao-app').style.display='none'" style="position: absolute; right: 10px; top: 10px; background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer;">×</button>
        <h4 style="margin: 0 0 10px 0;">Instale nosso App</h4>
        <p id="texto-instrucao-app" style="margin: 0 0 15px 0; font-size: 0.9rem;"></p>
        <button id="btnInstalarAcao" style="background: white; color: #018333; border: none; padding: 12px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; display: none;">Instalar agora</button>
    </div>

    <div class="modal-overlay" id="modalMinhaCarteirinha">
        <div class="modal-content" style="background: transparent; box-shadow: none; text-align: center; padding: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; height: 100vh; position: relative;">
            
            <button class="btn-fechar-modal" onclick="fecharModal('modalMinhaCarteirinha')" style="position: absolute; top: 15px; right: 15px; background: white; color: #1e293b; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 50px; height: 50px; border-radius: 50%; font-size: 2rem; border: none; cursor: pointer; z-index: 10000;">×</button>
            
            @if(Auth::user()->carteirinha_preview && !Auth::user()->carteirinha_bloqueada)
                
                <div style="transform: rotate(90deg) scale(1.6); transform-origin: center; z-index: 100;">
                    @include('components.carteirinha-visual')
                </div>

            @else
                <div style="background: white; padding: 35px 25px; border-radius: 16px; text-align: center; color: #1e293b; width: 100%; max-width: 350px; margin: 0 auto; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    <h3 style="margin-top: 0;">Carteirinha Indisponível</h3>
                    <p style="color: #64748b;">Você ainda não ativou seu documento digital ou ele encontra-se suspenso pela administração.</p>
                    <a href="{{ route('dashboard') }}#carteirinha" style="display: inline-block; padding: 12px 20px; background: #018333; color: white; border-radius: 8px; text-decoration: none; margin-top: 15px; font-weight: bold;">
                        Ir para o Painel
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            const banner = document.getElementById('banner-instrucao-app');
            const texto = document.getElementById('texto-instrucao-app');
            const btnInstalar = document.getElementById('btnInstalarAcao');

            texto.innerText = "Tenha acesso rápido ao Clube do Servidor na sua tela inicial.";
            btnInstalar.style.display = 'inline-block';
            banner.style.display = 'block';

            btnInstalar.addEventListener('click', () => {
                btnInstalar.style.display = 'none';
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') banner.style.display = 'none';
                    deferredPrompt = null;
                });
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
            if (isIOS) {
                const banner = document.getElementById('banner-instrucao-app');
                const texto = document.getElementById('texto-instrucao-app');
                texto.innerHTML = 'Toque no ícone de <strong>Compartilhar</strong> e escolha <strong>"Adicionar à Tela de Início"</strong>.';
                banner.style.display = 'block';
            }
        });
    </script>
</body>
</html>
