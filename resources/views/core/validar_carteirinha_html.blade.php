<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Validação de Carteirinha - Clube do Servidor</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        @font-face {
            font-family: 'Space Grotesk Local';
            src: url('{{ asset("fonts/SpaceGrotesk-VariableFont_wght.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        * {
            font-family: 'Space Grotesk Local', sans-serif !important;
            box-sizing: border-box;
        }
        body {
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .validation-card {
            background: white;
            border-radius: 16px;
            padding: 40px 30px;
            width: 100%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .status-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .status-success { color: #10b981; }
        .status-error { color: #ef4444; }
        .servidor-nome {
            font-size: 1.5rem;
            font-weight: bold;
            color: #111827;
            margin: 10px 0;
        }
        .servidor-info {
            color: #4b5563;
            font-size: 1.1rem;
            margin: 5px 0;
        }
        .servidor-foto {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #10b981;
            margin: 0 auto 20px auto;
            display: block;
        }
        .logo-prefeitura {
            width: 150px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="validation-card">
        <img src="{{ asset('img/logo-clube-cch.png') }}" alt="Clube do Servidor" class="logo-prefeitura">
        
        @if(isset($error))
            <div class="status-icon status-error"></div>
            <h2 style="color: #ef4444; margin-bottom: 10px;">Validação Falhou</h2>
            <p class="servidor-info">{{ $error }}</p>
        @elseif(isset($servidor))
            <div class="status-icon status-success"></div>
            
            @if($servidor->selfie)
                <img src="{{ route('foto.segura', ['arquivo' => basename($servidor->selfie)]) }}" alt="Foto do Servidor" class="servidor-foto">
            @endif
            
            <h2 style="color: #10b981; margin-bottom: 5px;">Vínculo Ativo</h2>
            <h3 class="servidor-nome">{{ $servidor->complete_name }}</h3>
            <p class="servidor-info"><strong>Secretaria:</strong> {{ $servidor->agency }}</p>
            <p class="servidor-info"><strong>Vínculo:</strong> {{ $servidor->contract_type }}</p>
            <p class="servidor-info" style="margin-top: 20px; font-size: 0.9rem; color: #6b7280;">Validado em: {{ now()->format('d/m/Y H:i') }}</p>
        @else
            <div class="status-icon status-error">️</div>
            <h2 style="color: #f59e0b; margin-bottom: 10px;">Atenção</h2>
            <p class="servidor-info">Nenhuma informação fornecida.</p>
        @endif
        
    </div>

</body>
</html>
