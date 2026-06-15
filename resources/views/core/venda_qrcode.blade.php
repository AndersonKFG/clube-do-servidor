<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>QR Code da Venda</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <style>
        :root {
            --cor-principal: #018333;
            --cor-fundo: #0f172a; /* Fundo escuro para destacar a tela no caixa */
            --cor-texto: #f8fafc;
        }

        body { margin: 0; font-family: 'Inter', sans-serif; background-color: var(--cor-fundo); color: var(--cor-texto); display: flex; flex-direction: column; min-height: 100vh; align-items: center; justify-content: center; text-align: center; padding: 20px; box-sizing: border-box;}

        .card-qr {
            background: white;
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 350px;
            color: #1e293b;
        }

        .empresa-nome { font-family: 'Space Grotesk', sans-serif; font-size: 1.3rem; margin: 0 0 5px 0; color: #0f172a; }
        .valor-texto { font-size: 2rem; font-weight: 800; color: var(--cor-principal); margin: 10px 0 20px 0; }

        /* NOVOS ESTILOS PARA OS VALORES E DESCONTO */
        .valores-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 15px 0 20px 0;
        }

        .valor-topo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 5px;
        }

        .valor-original {
            color: #ef4444; /* Vermelho */
            text-decoration: line-through;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .badge-desconto {
            background-color: var(--cor-principal);
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
        }

        /* A caixa onde o QR code vai ser desenhado */
        #qrcode-box {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px 0;
            padding: 10px;
            background: white;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
        }

        .timer-box {
            margin-top: 20px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #ef4444; /* Vermelho para dar urgência */
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .instrucao { margin-top: 30px; font-size: 0.95rem; color: #94a3b8; max-width: 300px; }
        
        .btn-cancelar {
            margin-top: 20px;
            color: #94a3b8;
            text-decoration: underline;
            font-size: 0.9rem;
            cursor: pointer;
            background: none;
            border: none;
        }

        /* ================= ANIMAÇÃO DE SUCESSO ================= */
        .sucesso-overlay {
            position: fixed; inset: 0; background: var(--cor-principal); z-index: 9999;
            display: none; flex-direction: column; align-items: center; justify-content: center;
            color: white; animation: fadeIn 0.3s ease-in-out;
        }

        .sucesso-texto {
            font-family: 'Space Grotesk', sans-serif; font-size: 2rem; font-weight: 700;
            margin-top: 20px; opacity: 0; animation: slideUp 0.5s ease-in-out 0.8s forwards;
        }

        /* O desenho do SVG do Check */
        .checkmark__circle { stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 4; stroke-miterlimit: 10; stroke: white; fill: none; animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards; }
        .checkmark { width: 100px; height: 100px; border-radius: 50%; display: block; stroke-width: 4; stroke: white; stroke-miterlimit: 10; margin: 0 auto; box-shadow: inset 0px 0px 0px white; animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both; }
        .checkmark__check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; }

        @keyframes stroke { 100% { stroke-dashoffset: 0; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
        @keyframes fill { 100% { box-shadow: inset 0px 0px 0px 50px #016226; } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* ================= ANIMAÇÃO DE ERRO/RECUSA (X ZINHO) ================= */
        .erro-overlay {
            position: fixed; inset: 0; background: #ef4444; z-index: 9999;
            display: none; flex-direction: column; align-items: center; justify-content: center;
            color: white; animation: fadeIn 0.3s ease-in-out;
        }

        .erro-texto {
            font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 700;
            margin-top: 20px; opacity: 0; text-align: center; padding: 0 20px;
            animation: slideUp 0.5s ease-in-out 0.8s forwards;
        }

        /* O desenho do SVG do X */
        .crossmark__circle { stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 4; stroke-miterlimit: 10; stroke: white; fill: none; animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards; }
        .crossmark { width: 100px; height: 100px; border-radius: 50%; display: block; stroke-width: 4; stroke: white; stroke-miterlimit: 10; margin: 0 auto; box-shadow: inset 0px 0px 0px white; animation: fillRed .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both; }
        .crossmark__check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; }

        @keyframes fillRed { 100% { box-shadow: inset 0px 0px 0px 50px #b91c1c; } }
    </style>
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

    <div class="sucesso-overlay" id="tela-sucesso">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
        </svg>
        <div class="sucesso-texto">APROVADO!</div>
    </div>

    <div class="erro-overlay" id="tela-erro">
        <svg class="crossmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="crossmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="crossmark__check" fill="none" d="M16 16 36 36 M36 16 16 36"/>
        </svg>
        <div class="erro-texto" id="texto-erro-dinamico">VENDA RECUSADA!</div>
    </div>

    <div class="card-qr">
        <h2 class="empresa-nome">{{ $venda->empresa->nome_empresa }}</h2>
        <div class="valores-container">
            @if($venda->valor_total > $venda->valor_pago)
            <div class="valor-topo">
                <span class="valor-original">R$ {{ $venda->valor_total }}</span>
                <span class="badge-desconto">{{ $percentual_desconto }}% OFF</span>
            </div>
            @endif
            
            <div class="valor-texto">R$ {{ $venda->valor_pago }}</div>
        </div>
        
        <div id="qrcode-box" style="position: relative; display: inline-block;">
            <img src="{{ asset('img/logo-clube-cch.png') }}" alt="Logo Clube" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 50px; height: 50px; background: white; padding: 2px; border-radius: 5px;">
        </div>

        <div class="timer-box">
            ⏱️ Expira em: <span id="timer-display">--:--</span>
        </div>
    </div>

    <p class="instrucao">Mostre esta tela para o funcionário do caixa escaneá-la e validar o seu desconto.</p>
    
    <a href="{{ route('hub') }}" class="btn-cancelar">Cancelar e voltar</a>

    <input type="hidden" id="urlValidacao" value="{{ $url_validacao }}">
    <input type="hidden" id="segundosRestantes" value="{{ $segundos_restantes }}">
    <input type="hidden" id="tokenVenda" value="{{ $venda->token_validacao }}">

    <script>
        // 1. GERA O QR CODE NA TELA
        const urlValidacao = document.getElementById('urlValidacao').value;
        new QRCode(document.getElementById("qrcode-box"), {
            text: urlValidacao,
            width: 200,
            height: 200,
            colorDark : "#0f172a",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });

        // 2. CRONÔMETRO DE 10 MINUTOS
        let tempoRestante = parseInt(document.getElementById('segundosRestantes').value);
        const timerDisplay = document.getElementById('timer-display');

        function atualizarTimer() {
            if (tempoRestante <= 0) {
                window.location.href = "{{ route('hub') }}"; // Recarrega se o tempo acabar
                return;
            }
            
            const minutos = Math.floor(tempoRestante / 60);
            const segundos = tempoRestante % 60;
            timerDisplay.textContent = `${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;
            tempoRestante--;
        }
        
        atualizarTimer(); // Roda a primeira vez
        setInterval(atualizarTimer, 1000); // Roda a cada 1 segundo

        // 3. POLLING: Fica checando o servidor a cada 3 segundos pra ver se o lojista validou
        const tokenVenda = document.getElementById('tokenVenda').value;
        const telaSucesso = document.getElementById('tela-sucesso');
        const telaErro = document.getElementById('tela-erro');
        const textoErroDinamico = document.getElementById('texto-erro-dinamico');
        let pollingInterval = null;
        
        pollingInterval = setInterval(() => {
            fetch(`/api/venda/${tokenVenda}/status`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'aprovada') {
                        clearInterval(pollingInterval);
                        telaSucesso.style.display = 'flex';
                        setTimeout(() => { window.location.href = "{{ route('hub') }}"; }, 2500);

                    } else if (data.status === 'recusada' || data.status === 'expirada') {
                        // Para de consultar o servidor
                        clearInterval(pollingInterval);
                        
                        // Define a mensagem dinamicamente baseada no que aconteceu
                        if (data.status === 'recusada') {
                            textoErroDinamico.textContent = "COMPRA RECUSADA PELO LOJISTA!";
                        } else {
                            textoErroDinamico.textContent = "TEMPO LIMITE EXPIRADO!";
                        }
                        
                        // Mostra o overlay vermelho com o X
                        telaErro.style.display = 'flex';
                        
                        // Espera 2.5 segundos para o usuário ver e aceitar o destino, depois joga pro Hub
                        setTimeout(() => {
                            window.location.href = "{{ route('hub') }}";
                        }, 3500);
                    }
                });
        }, 3000); // Checa a cada 3 segundos

    </script>
</body>
</html>
