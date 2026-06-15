
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vínculo Localizado</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card-sucesso { background: white; padding: 40px 30px; border-radius: 20px; max-width: 450px; width: 100%; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; border: 1px solid #e5e7eb; box-sizing: border-box; }
        .card-sucesso h1 { margin: 0 0 10px 0; font-family: 'Space Grotesk', sans-serif; color: #018333; font-size: 1.8rem; }
        .info-box { background: #f8fafc; border: 1px solid #cbd5e1; padding: 20px; border-radius: 12px; margin: 25px 0; text-align: left; }
        .info-box p { margin: 8px 0; color: #334155; font-size: 0.95rem; }
        .btn-prosseguir { display: block; width: 100%; padding: 15px; background: #018333; color: white; border: none; border-radius: 10px; font-weight: bold; font-size: 1.1rem; cursor: pointer; text-decoration: none; transition: background 0.2s; box-sizing: border-box; }
        .btn-prosseguir:hover { background: #016226; }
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

    <div class="card-sucesso">
        <h1>Conta Registrada como Servidor!</h1>
        <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Você foi localizado na base de dados dos servidores municipais.</p>
        
        <div class="info-box">
            <p><strong>Vínculo Atribuído:</strong> {{ $base->vinculo }}</p>
            <p><strong>Secretaria:</strong> {{ $base->secretaria }}</p>
            <p><strong>Matrícula:</strong> {{ $base->matricula }}</p>
        </div>
        
        <p style="font-size: 0.8rem; color: #94a3b8; margin-bottom: 25px;">Essas informações são auditadas pelo RH e não podem ser alteradas por aqui.</p>
        
        <a href="{{ route('hub') }}" class="btn-prosseguir">Acessar o Aplicativo</a>
    </div>

</body>
</html>
