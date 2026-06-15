<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Escanear QR Code</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background-color: #0f172a; color: white; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        .app-header { padding: 15px 20px; display: flex; align-items: center; gap: 15px; background: #1e293b; z-index: 10; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        .btn-voltar { color: white; text-decoration: none; font-size: 1.5rem; }
        
        .scanner-container {
            flex: 1;
            position: relative;
            background: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #reader { width: 100%; max-width: 600px; margin: 0 auto; }
        /* Removido o object-fit: cover para não distorcer o processamento da biblioteca */
        
        .scanner-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 5;
        }

        .target-box {
            width: 250px;
            height: 250px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            position: relative;
            box-shadow: 0 0 0 10000px rgba(15, 23, 42, 0.85); /* Escurece tudo ao redor */
        }
        
        .target-box::before, .target-box::after, .target-box > span::before, .target-box > span::after {
            content: '';
            position: absolute;
            width: 40px;
            height: 40px;
            border-color: #10b981;
            border-style: solid;
            border-width: 0;
        }
        .target-box::before { top: -2px; left: -2px; border-top-width: 4px; border-left-width: 4px; border-top-left-radius: 20px; }
        .target-box::after { top: -2px; right: -2px; border-top-width: 4px; border-right-width: 4px; border-top-right-radius: 20px; }
        .target-box > span::before { bottom: -2px; left: -2px; border-bottom-width: 4px; border-left-width: 4px; border-bottom-left-radius: 20px; }
        .target-box > span::after { bottom: -2px; right: -2px; border-bottom-width: 4px; border-right-width: 4px; border-bottom-right-radius: 20px; }

        .scan-line {
            width: 100%;
            height: 3px;
            background: #10b981;
            position: absolute;
            top: 50%;
            box-shadow: 0 0 10px #10b981;
            animation: scan 2s infinite linear;
        }
        
        @keyframes scan {
            0% { top: 10%; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: 90%; opacity: 0; }
        }

        .instrucao {
            position: absolute;
            bottom: 40px;
            text-align: center;
            width: 100%;
            color: #e2e8f0;
            font-size: 1.1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
            font-weight: 500;
            z-index: 10;
        }

        /* ================= CSS DO MODAL DE RESULTADO ================= */
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.9); z-index: 2000; justify-content: center;
            align-items: center; backdrop-filter: blur(8px);
        }
        .modal-content {
            background: white; border-radius: 24px; padding: 35px 20px; width: 90%; 
            max-width: 400px; position: relative; color: #1e293b; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .btn-fechar-modal {
            position: absolute; top: -15px; right: -15px; background: #ef4444; border: 3px solid white;
            width: 40px; height: 40px; border-radius: 50%; font-size: 1.5rem; color: white; font-weight: bold;
            cursor: pointer; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .loading-camera {
            position: absolute; color: white; text-align: center; z-index: 1;
        }
    </style>
    <style>
        @font-face {
            font-family: 'Space Grotesk Local';
            src: url('{{ asset("fonts/SpaceGrotesk-VariableFont_wght.ttf") }}') format('truetype');
            font-weight: normal; font-style: normal;
        }
        * { font-family: 'Space Grotesk Local', sans-serif !important; }
    </style>
</head>
<body>

    <header class="app-header">
        <a href="{{ route('hub') }}" class="btn-voltar">←</a>
        <h2 style="margin:0; font-size: 1.3rem;">Escanear QR Code</h2>
    </header>

    <div class="scanner-container">
        <div class="loading-camera">
            <svg style="animation: spin 1s linear infinite; width: 40px; height: 40px; margin-bottom: 10px; color: #10b981;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p style="margin: 0;">Iniciando câmera...</p>
        </div>
        <div id="reader"></div>
        <div class="scanner-overlay" id="scannerOverlay" style="display: none;">
            <div class="target-box">
                <span></span>
                <div class="scan-line"></div>
            </div>
            <div class="instrucao">Aponte para o QR Code</div>
        </div>
    </div>
    
    <style>@keyframes spin { 100% { transform: rotate(360deg); } }</style>

    <!-- ================= MODAL QUE RECEBE OS DADOS ================= -->
    <div class="modal-overlay" id="modalResultadoValidacao">
        <div class="modal-content">
            <button class="btn-fechar-modal" onclick="fecharModalEReiniciar()">×</button>
            <div id="resultadoValidador"></div>
        </div>
    </div>

    <script>
        const html5QrCode = new Html5Qrcode("reader");
        let isScanning = false;

        function abrirModal() {
            document.getElementById('modalResultadoValidacao').style.display = 'flex';
        }

        function fecharModalEReiniciar() {
            document.getElementById('modalResultadoValidacao').style.display = 'none';
            window.location.reload(); 
        }

        function onScanSuccess(decodedText) {
            if(isScanning) return; // Evita múltiplas leituras simultâneas
            isScanning = true;
            html5QrCode.stop().then(() => {
                document.getElementById('scannerOverlay').style.display = 'none';
                processarLeitura(decodedText);
            }).catch(err => console.log(err));
        }

        function processarLeitura(decodedText) {
            try {
                let urlLida = new URL(decodedText);
                let caminho = urlLida.pathname;

                fetch('/api/identificar-qr?path=' + encodeURIComponent(caminho))
                    .then(response => {
                        if (!response.ok) throw new Error("QR Code não reconhecido pelo sistema.");
                        return response.json();
                    })
                    .then(data => {
                        if (data.type === 'venda') {
                            // Se for venda, faz redirect para a tela de aprovação da loja
                            window.location.href = data.url;
                        } else if (data.type === 'carteirinha') {
                            // Se for carteirinha, busca o fragmento HTML do servidor e exibe no modal
                            fetch(data.url)
                                .then(res => res.text())
                                .then(html => {
                                    document.getElementById('resultadoValidador').innerHTML = html;
                                    abrirModal();
                                });
                        }
                    })
                    .catch(error => {
                        alert(error.message);
                        window.location.reload();
                    });

            } catch (e) {
                alert("QR Code inválido.");
                window.location.reload();
            }
        }

        // Iniciar câmera automaticamente
        html5QrCode.start(
            { facingMode: "environment" }, 
            { fps: 10 }, // Sem qrbox para ler a tela inteira, garantindo captura instantânea
            onScanSuccess
        ).then(() => {
            document.querySelector('.loading-camera').style.display = 'none';
            document.getElementById('scannerOverlay').style.display = 'flex';
        }).catch((err) => {
            document.querySelector('.loading-camera').innerHTML = "<p style='color:#ef4444'>Câmera bloqueada ou indisponível.<br>Verifique as permissões.</p>";
        });
    </script>
</body>
</html>
